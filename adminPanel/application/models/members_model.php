<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Members_model extends CI_Model {
	var $table = 'free_user';
	var $column_search = array('id','date','userid','mid','gender','name','mobileno');
	//var $column = array('name','mobileno','emailid','userid','gender'); //set column field database for order and search
	var $order = array('id' => 'desc',); // default order 
	public function __construct()
	{
		parent::__construct();
	}
	private function _get_datatables_query()
	{
	    
	    if($this->input->post('gender'))
        {
            $this->db->where('gender',$this->input->post('gender'));
        }
        
        if($this->input->post('dosham'))
        {
            $this->db->where('dhosam_type',$this->input->post('dosham'));
        }
        
        if($this->input->post('subcaste'))
        {
            $this->db->where('subcaste',$this->input->post('subcaste'));
        }
        
        if($this->input->post('from_date'))
        {
            $this->db->where('date >=',date('Y-m-d',strtotime($this->input->post('from_date'))));
        }
        
        if($this->input->post('to_date'))
        {
            $this->db->where('date <=',date('Y-m-d',strtotime($this->input->post('from_date'))));
        }


		$this->db->from($this->table);
		$i = 0;
	
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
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
			

				
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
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
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$this->db->where('status >',0);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered()
	{
		$this->_get_datatables_query();
		$this->db->where('status >',0);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
	    $this->db->where('status >',0);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	public function free()
	{
      $this->db->select('*');
	$this->db->from($this->table);
	$this->db->order_by('id','desc');
	return $this->db->get()->result_array();
	}
	
	private function _get_free_datatables_query()
	{
		$this->db->from($this->table);
		$i = 0;
	
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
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
				// 	$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}
	function get_free_datatables()
	{
		$this->_get_free_datatables_query();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$this->db->where('usertype','free_user');
		$query = $this->db->get();
		return $query->result();
	}

	function count_free_filtered()
	{
		$this->_get_free_datatables_query();
		$this->db->where('usertype','free_user');
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_free_all()
	{
	    $this->db->where('usertype','free_user');
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}


	private function _get_premium_datatables_query()
	{
		$this->db->from($this->table);
		$i = 0;
	
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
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
				// 	$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}
	function get_premium__datatables()
	{
		$this->_get_premium_datatables_query();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$this->db->where('usertype !=','free_user');
		$query = $this->db->get();
		return $query->result();
	}

	function count_premium_filtered()
	{
		$this->_get_premium_datatables_query();
		$this->db->where('usertype !=','free_user');
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_premium_all()
	{
	    $this->db->where('usertype !=','free_user');
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
	
	private function _get_delete_datatables_query()
	{
		$this->db->from($this->table);
		$i = 0;
	
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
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
				// 	$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}
	function get_delete_datatables()
	{
		$this->_get_delete_datatables_query();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$this->db->where('status',0);
		$query = $this->db->get();
		return $query->result();
	}

	function count_delete_filtered()
	{
		$this->_get_free_datatables_query();
		$this->db->where('status',1);
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_delete_all()
	{
	    $this->db->where('status',1);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->update($this->table,array('status'=>0));
	}
}
