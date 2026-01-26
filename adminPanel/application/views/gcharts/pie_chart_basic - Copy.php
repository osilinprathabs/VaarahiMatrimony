<div class="rightpanel">
      <ul class="breadcrumbs">
        <li><a href="<?php echo base_url();?>dashboard"><i class="iconfa-home"></i></a>       <span class="separator"></span></li>
        <li><a href="<?php echo base_url();?>lead">Analysis</a> <span class="separator"></span></li>        
      </ul>   
  <div class="maincontent">
        <div class="maincontentinner">
          <div class="widget">
            <div class="widgetcontent">
              <div class="row-fluid">
<div class="span6">
<?php
    echo $this->gcharts->PieChart('Foods')->outputInto('food_div');
    echo $this->gcharts->div(600,500);
    if($this->gcharts->hasErrors())
    {
        echo $this->gcharts->getErrors();
    }?>
</div>
  <div class="span6">
  <?php 
    echo $this->gcharts->DonutChart('Anbu')->outputInto('anbu_div');
echo $this->gcharts->div(500, 400);

if($this->gcharts->hasErrors())
{
    echo $this->gcharts->getErrors();
} 
  ?> 
</div> 
<div class="span12">
<table class="table table-bordered" style="width:90%">
<thead>
  <tr>
  <th style="width:15px;">User Name</th>  
  <th style="width:5px;">Lead</th>
  <th style="width:5px;">Warm</th>
  <th style="width:5px;">Intromail</th>  
  <th style="width:5px;">Hot</th>
  <th style="width:5px;">Pending</th>
  <th style="width:5px;">OrderConfirmed</th>
  <th style="width:5px;">Canceled</th>
  <th style="width:5px;">Payment Pending</th>
  <th style="width:5px;">C_Month</th>
  </tr>
</thead>
<tbody>
<?php 
    //$id=$this->session->userdata['admin_id'];
    //$getmemberid=$this->db->where('admin_id',$id)->get('membership')->result();
	$getmemberid=$this->db->get('salesperson')->result();
     $count=count($getmemberid);
    if($count>0)
    { 
      $months=date('m');
      foreach($getmemberid as $g)
      {
        
        $userlead=$this->db->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
        $currentmonthlead=$this->db->where('month(date)',$months)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
        $warm=$this->db->where('lead_status',2)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$intromail=$this->db->where('lead_status',3)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$hot=$this->db->where('lead_status',4)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$pend=$this->db->where('lead_status',5)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
        $orderconfirmed=$this->db->where('lead_status',6)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$cancel=$this->db->where('lead_status',7)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
        $paymentpending=$this->db->where('lead_status',8)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
                        
        $getwarm[]=$warm;
        $getintromail[]=$intromail;
		$gethot[]=$hot;
        $getpend[]=$pend;
		$getorderconfirmed[]=$orderconfirmed;
        $getcancel[]=$cancel;
        $getpaymentpending[]=$paymentpending;
        $t_lead[]=$userlead;
        $ch_lead[]=$currentmonthlead;
?>
<tr>
      <td><?php echo $g->name;?></td>
      <td><?php echo $userlead;?></td>
      <td><?php echo $warm;?></td>
      <td><?php echo $intromail;?></td>
      <td><?php echo $hot;?></td>
      <td><?php echo $pend;?></td>
	  <td><?php echo $orderconfirmed;?></td>
      <td style="color:red;"><?php echo $cancel;?></td>
      <td style="color:green;"><?php echo $paymentpending;?></td>
      <td><?php echo $currentmonthlead;?></td>
</tr>
<?php } } ?>
</tbody>
<tfoot>
  <tr>
  <td ><B style="font-size: 18px;">Total</B></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($t_lead);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($getwarm);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($getintromail);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($gethot);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($getpend);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($getorderconfirmed);?></b></td>
  <td><b style="font-size: 18px;color:red;"><?php echo array_sum($getcancel);?></b></td>
  <td><b style="font-size: 18px;color:green;"><?php echo array_sum($getpaymentpending);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($ch_lead);?></b></td>
  </tr>
</tfoot>
</table>
<div class="span6">
<B style="font-size: 16px;">C_Month = Current Month Lead</B>
</div>
</div>


