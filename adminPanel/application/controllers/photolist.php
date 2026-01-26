<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Photolist extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			 $this->session->set_flashdata('msg1','Login To Continue');
			redirect('login');
		}
		else
		{
			
		}
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('photolistmodel','posts');	
	}

	public function index()
	{
        $this->load->view('photolist');			
	}
	
  public function photo_list()
  {
    $list = $this->posts->get_datatables();
    $data = array();
    $no = $_POST['start'];
    $a=1;    
    foreach ($list as $posts) {      
      $no++;
      $row = array();
      $row[] = $a++;
	  $row[] = $posts->userid;
      $row[] = $posts->file_name;                        
      if($posts->status=='0')
      {
        $poststatus='<span style="color:red;">Waiting for approvel</span>';
      }
      elseif($posts->status=='1')
      {
        $poststatus='<span style="color:green;">Approved</span>';
      }
      else{
		$poststatus='<span style="color:red;">Rejected</span>';  
	  }      
      $row[] = $poststatus;
      //$row[] = '<a class="btn btn-primary btn-custom waves-effect waves-light" href="'.base_url('photolist/view/'.base64_encode($posts->id)).'" >View</a>';   
      $row[] = '<a href="http://indianmatrimony.co//photos/'.$posts->file_name.'" target="_blank"><img src="http://indianmatrimony.co//photos/'.$posts->file_name.'" width="100px;" height="100px;" ></a>';
	  if($posts->status=='1')
                 {    
                       $row[]='<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu">  
					        <li><a href="javascript:void()" style="color: #0066b3;" onclick="reject_posts('."'".$posts->id."'".')"">Reject</a></li>
                            <li><a href="javascript:void()" style="color: #0066b3;" onclick="delete_posts('."'".$posts->id."'".')"">Delete</a></li>                           
                        </ul>
                      </div>';                  
                 }
      elseif($posts->status=='2')
                 {    
                       $row[]='<div class="btn-group">
                    <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                       <ul class="dropdown-menu" role="menu">  
					        <li><a href="javascript:void()" style="color: #0066b3;" onclick="approve_posts('."'".$posts->id."'".')"">Approve</a></li>
                            <li><a href="javascript:void()" style="color: #0066b3;" onclick="delete_posts('."'".$posts->id."'".')"">Delete</a></li>                           
                        </ul>
                      </div>';                  
                 }
	  else{    
                  $row[]='<div class="btn-group">
                  <button type="button" class="btn btn-purple btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Manage <span class="caret"></span></button>
                     <ul class="dropdown-menu" role="menu">
                         <li><a href="javascript:void()" style="color: #0066b3;" onclick="approve_posts('."'".$posts->id."'".')"">Approve</a></li>
                         <li><a href="javascript:void()" style="color: #0066b3;" onclick="reject_posts('."'".$posts->id."'".')"">Reject</a></li>
						 <li><a href="javascript:void()" style="color: #0066b3;" onclick="delete_posts('."'".$posts->id."'".')"">Delete</a></li>                         
                      </ul>
                    </div>';
                 }
    $data[] = $row;
  }
  $output = array(
    "draw" => $_POST['draw'],
    "recordsTotal" => $this->posts->count_all(),
    "recordsFiltered" => $this->posts->count_filtered(),
    "data" => $data,
  );
  //output to json format
  echo json_encode($output);
}
 
  public function ajax_delete($id)
  {
    $this->posts->delete_by_id($id);
    echo json_encode(array("status" => TRUE));
  }

  public function approve_posts($id)
  {	  
     $data = array(
       'status'=>'1',      
      );
    $this->posts->update(array('id' => $id), $data);
    echo json_encode(array("status" => TRUE));
  }
  public function reject_posts($id)
  {	  
     $data = array(
       'status'=>'2',      
      );
    $this->posts->update(array('id' => $id), $data);
    echo json_encode(array("status" => TRUE));
  }
}	