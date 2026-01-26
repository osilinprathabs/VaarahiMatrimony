<?php
error_reporting(0);
$profilesgetdata=$this->db->get('login')->result_array();
foreach ($profilesgetdata as $key => $profilesgetdatas) {
  $companyname=$profilesgetdatas['companyname'];
  $companylogo=$profilesgetdatas['companylogo'];
}
?>
<!doctype html>
<html class="fixed">
<head>
<meta charset="UTF-8">
<title>Analysis | <?php echo $companyname;?></title>
<meta name="keywords" content="HTML5 Admin Template" />
<meta name="description" content="Porto Admin - Responsive HTML5 Template">
<meta name="author" content="okler.net">

<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

<link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/font-awesome/css/font-awesome.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/css/datepicker3.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/jquery-datatables-bs3/assets/css/datatables.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/select2/select2.css" />

<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme.css" />

<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/skins/default.css" />

<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme-custom.css">
<script src="<?php echo base_url();?>assets/vendor/modernizr/modernizr.js"></script>
<style>
.required
{
  color:red
}
.qoutation p{margin: 6px 0px 10px;}
</style>	
</head>
<body>
<section class="body">
<?php $this->load->view('admin/includes/header');?>
<section role="main" class="content-body">
<header class="page-header"><h2>Analysis</h2></header>
</section>
<div class="row" style="margin-left: 260px;margin-right: 20px;">
<section class="panel">
<header class="panel-heading">
	<div class="panel-actions">
		<a href="#" class="panel-action panel-action-toggle" data-panel-toggle></a>
		<a href="#" class="panel-action panel-action-dismiss" data-panel-dismiss></a>
	</div>
	<h2 class="panel-title">Analysis</h2>
</header>
<div class="panel-body">
<div class="rightpanel" >      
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
  <!--<div class="span6">
  <?php 
    echo $this->gcharts->DonutChart('Anbu')->outputInto('anbu_div');
echo $this->gcharts->div(500, 400);

if($this->gcharts->hasErrors())
{
    echo $this->gcharts->getErrors();
} 
  ?> 
</div> -->
<div class="span12">
<table class="table table-bordered" style="width:90%">
<thead>
  <tr>
  <th style="width:15px;">User Name</th>  
  <th style="width:5px;">Lead</th>
  <th style="width:5px;">Pending</th>
  <th style="width:5px;">OrderConfirmed</th>
  <th style="width:5px;">Canceled</th>
  <th style="width:5px;">C_Month</th>
  </tr>
</thead>
<tbody>
<?php 
    //$id=$this->session->userdata['admin_id'];
    //$getmemberid=$this->db->where('admin_id',$id)->get('membership')->result();
	$getmemberid=$this->db->where('username !=','')->get('salesperson')->result();
     $count=count($getmemberid);
    if($count>0)
    { 
      $months=date('m');
      foreach($getmemberid as $g)
      {
        
        $userlead=$this->db->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
        $currentmonthlead=$this->db->where('month(date)',$months)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$pend=$this->db->where('lead_status','Pending')->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
        $orderconfirmed=$this->db->where('lead_status',6)->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
		$cancel=$this->db->where('lead_status','Cancelled')->where('salespersonid',$g->salespersonid)->get('addlead')->num_rows();
                        
        $getpend[]=$pend;
		$getorderconfirmed[]=$orderconfirmed;
        $getcancel[]=$cancel;
        $t_lead[]=$userlead;
        $ch_lead[]=$currentmonthlead;
?>
<tr>
      <td><?php echo $g->username;?></td>
      <td><?php echo $userlead;?></td>
      <td><?php echo $pend;?></td>
	  <td><?php echo $orderconfirmed;?></td>
      <td style="color:red;"><?php echo $cancel;?></td>
      <td><?php echo $currentmonthlead;?></td>
</tr>
<?php } } ?>
</tbody>
<tfoot>
  <tr>
   <td ><B style="font-size: 18px;">Total</B></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($t_lead);?></b></td>  
  <td><b style="font-size: 18px;"><?php echo array_sum($getpend);?></b></td>
  <td><b style="font-size: 18px;"><?php echo array_sum($getorderconfirmed);?></b></td>
  <td><b style="font-size: 18px;color:red;"><?php echo array_sum($getcancel);?></b></td>  
  <td><b style="font-size: 18px;"><?php echo array_sum($ch_lead);?></b></td>
  </tr>
</tfoot>
</table>
<div class="span6">
<B style="font-size: 16px;">C_Month = Current Month Lead</B>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Vendor -->
		<script src="<?php echo base_url();?>/assets/vendor/jquery/jquery.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/bootstrap/js/bootstrap.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/nanoscroller/nanoscroller.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/magnific-popup/magnific-popup.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>
		
		<!-- Specific Page Vendor -->
		<script src="<?php echo base_url();?>/assets/vendor/jquery-ui/js/jquery-ui-1.10.4.custom.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jquery-ui-touch-punch/jquery.ui.touch-punch.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jquery-appear/jquery.appear.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/bootstrap-multiselect/bootstrap-multiselect.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jquery-easypiechart/jquery.easypiechart.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/flot/jquery.flot.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/flot-tooltip/jquery.flot.tooltip.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/flot/jquery.flot.pie.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/flot/jquery.flot.categories.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/flot/jquery.flot.resize.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jquery-sparkline/jquery.sparkline.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/raphael/raphael.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/morris/morris.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/gauge/gauge.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/snap-svg/snap.svg.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/liquid-meter/liquid.meter.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/jquery.vmap.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/data/jquery.vmap.sampledata.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/jquery.vmap.world.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/continents/jquery.vmap.africa.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/continents/jquery.vmap.asia.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/continents/jquery.vmap.australia.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/continents/jquery.vmap.europe.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/continents/jquery.vmap.north-america.js"></script>
		<script src="<?php echo base_url();?>/assets/vendor/jqvmap/maps/continents/jquery.vmap.south-america.js"></script>
		
		<!-- Theme Base, Components and Settings -->
		<script src="<?php echo base_url();?>/assets/javascripts/theme.js"></script>
		
		<!-- Theme Custom -->
		<script src="<?php echo base_url();?>/assets/javascripts/theme.custom.js"></script>
		
		<!-- Theme Initialization Files -->
		<script src="<?php echo base_url();?>/assets/javascripts/theme.init.js"></script>

		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables/media/js/jquery.dataTables.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables/extras/TableTools/js/dataTables.tableTools.min.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables-bs3/assets/js/datatables.js"></script>
		

		<!-- Examples -->
		<script src="<?php echo base_url();?>/assets/javascripts/dashboard/examples.dashboard.js"></script>
<script src="<?php echo base_url();?>assets/javascripts/ui-elements/examples.modals.js"></script>
<!-- Examples -->
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.default.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.row.with.details.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.tabletools.js"></script>
		<script type="text/javascript">
	$(document).ready(function(){
		$( "#crm" ).addClass( "nav-expanded" );
        $('.dashboard').addClass("nav-active");		
	});
</script>
</body>
</html>