<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Basic_search extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
	
	}
	public function index()
	{
		$this->load->view('basic_search');
	}
	
	public function reports()
	{
	    //echo "<pre>"; print_r($_POST); exit;
	    $min_age = $this->input->post('min_age');
        $max_age = $this->input->post('max_age');
        $min_height = $this->input->post('min_height');
        $max_height = $this->input->post('max_height');
        $marital_status = $this->input->post('marital_status');
        $raasi = $this->input->post('raasi');
        $star = $this->input->post('star');
        $dosham = $this->input->post('dosham');
        $subcaste = $this->input->post('subcaste');
	
	    $query = "SELECT * FROM `free_user` WHERE `status` > 0 AND `age` >= '$min_age' AND `age` <= '$max_age' AND `age` >= '$min_height' AND `height` <= '$max_height' ";
	    $mcount = count($marital_status);
    
    if($marital_status[0] == 'Any') {
        
    }
    else {
        
        if($mcount==1)
        {
            $query .=" AND ";
            $query .=" `maritalstatus` = '$marital_status[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$mcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `maritalstatus` = '$marital_status[$i]' ";
                } else {
                    $query .="OR `maritalstatus` = '$marital_status[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    $rcount = count($raasi);
    
    if($raasi[0] == 'Any')
    {
        
    }
    else
    {
        
        if($rcount==1)
        {
            $query .=" AND ";
            $query .=" `raasi` = '$raasi[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$rcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `raasi` = '$raasi[$i]' ";
                } else {
                    $query .="OR `raasi` = '$raasi[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    
    $stcount = count($star);
    
    if($star[0] == 'Any')
    {
        
    }
    else
    {
        
        if($stcount==1)
        {
            $query .=" AND ";
            $query .=" `star` = '$star[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$stcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `star` = '$star[$i]' ";
                } else {
                    $query .="OR `star` = '$star[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }    
        $dcount = count($dosham);
    
    if($dosham[0] == 'Any')
    {
        
    }
    else
    {
        
        if($dcount==1)
        {
            $query .=" AND ";
            $query .=" `dhosam_type` = '$dosham[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$dcount;$i++)
            {
                if ($i == 0) {
                    $query .=" `dhosam_type` = '$dosham[$i]' ";
                } else {
                    $query .="OR `dhosam_type` = '$dosham[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
    $scount = count($subcaste);
    
    if($subcaste[0] == 'Any')
    {
        
    }
    else
    {
        
        if($scount==1)
        {
            $query .=" AND ";
            $query .=" `subcaste` = '$subcaste[0]' ";
        } 
        else 
        {
            $query .=" AND ";
            $query .=" ( ";
            for($i=0;$i<$scount;$i++)
            {
                if ($i == 0) {
                    $query .=" `subcaste` = '$subcaste[$i]' ";
                } else {
                    $query .="OR `subcaste` = '$subcaste[$i]' ";
                }
            
            }
            $query .=" ) ";
        }
    }
    
	
	        $querys = $this->db->query($query)->result_array();
	        
	   //     echo $this->db->last_query(); exit;
	        
	        $data['result'] = $querys;
	        
	        $this->load->view('search_details',$data);
	
	
	
	}

}