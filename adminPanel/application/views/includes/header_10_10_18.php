<?php
$profilesgetdata=$this->db->get('login')->result_array();
foreach ($profilesgetdata as $key => $profilesgetdatas) {
$companyname=$profilesgetdatas['companyname'];
$companylogo=$profilesgetdatas['companylogo'];
}
?>
<!-- start: header -->
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/lineicons/css/lineicons.css" />
<header class="header">
<div class="logo-container">
<a href="<?php echo base_url();?>admin/dashboard" class="logo">

<!--<b style="font-size:25px;">DEMO CRM</b>-->
<!--<img src="<?php echo base_url();?>upload/<?php echo $companylogo;?>" height="55" alt="Porto Admin"  style="margin-top: -11px;"/>-->
</a>
<div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
<i class="fa fa-bars" aria-label="Toggle sidebar"></i>
</div>
</div>

<!-- start: search & user box -->
<div class="header-right">
<?php
@$lastlogin=date('d/m/Y-h:i A',strtotime(str_replace('-', '/', $this->session->userdata('lastlogin'))));

if($this->session->userdata('lastlogin'))
{

?>
<span style="font-size: 15px;color: #434A62; ;"><b><i>Last Login : <?php echo $lastlogin;?></i></b></span>

<?php } ?>	
<span class="separator"></span>
<ul class="notifications">
<?php
$notifications1=$this->db->where('notification_status',1)->get('emicollections')->result_array();
$count1=count($notifications1);

$notifications=$this->db->where('notificationstatus',1)->get('servicecall')->result_array();
$count2=count($notifications);


$notifications3=$this->db->where('notification_status',1)->get('creditcollections')->result_array();
$count3=count($notifications3);

$notifications2=$this->db->where('notificationstatus',1)->get('installation')->result_array();
$count22=count($notifications2);

$notifications4=$this->db->where('notification_status',1)->get('addquotation')->result_array();
$count4=count($notifications4);

$notifications5=$this->db->where('notification_status',1)->get('addinvoice')->result_array();
$count5=count($notifications5);



$count=$count1+$count2+$count22+$count3+$count4+$count5;

?>



<li>
<a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown">
<i class="fa fa-bell"></i>
<span class="badge"><?php echo $count;?></span>
</a>

<div class="dropdown-menu notification-menu">
<div class="notification-title">
<span class="pull-right label label-default"><?php echo $count;?></span>
Notification
</div>

<div class="content">
<ul>
<?php
if($notifications4)
{

foreach ($notifications4 as $asd4) {

?>
<li>
<a href="<?php echo base_url();?>admin/view_followup/viewsfollowup/<?php echo $asd4['leadid'];?>" class="clearfix">
<div class="image">
<i class="fa fa-check-circle-o bg-danger"></i>
</div>
<span class="title">Approval For Quotation</span>

</a>
</li>
<?php	
}
}
?>

<?php
if($notifications5)
{

foreach ($notifications5 as $asd5) {

?>
<li>
<a href="<?php echo base_url();?>admin/view_followup/viewsfollowup/<?php echo $asd5['leadid'];?>" class="clearfix">
<div class="image">
<i class="fa fa-check-circle-o bg-danger"></i>
</div>
<span class="title">Approval For Invoice</span>

</a>
</li>
<?php	
}
}
?>

<?php
if($notifications1)
{

foreach ($notifications1 as $asd1) {

?>
<li>
<a href="<?php echo base_url();?>admin/notification/emi_notification/<?php echo $asd1['id'];?>" class="clearfix">
<div class="image">
<i class="fa fa-check-circle-o bg-danger"></i>
</div>
<span class="title">Approval For EMI Collection</span>

</a>
</li>
<?php	
}
}
?>


<?php
if($notifications)
{

foreach ($notifications as $asd) {

?>
<li>
<!-- <a href="#servicenotification<?php echo $asd['id'];?>" class="clearfix modal-with-form"> -->
<a class="modal-with-form" href="#servicenotification<?php echo $asd['id'];?>">
<div class="image">
<i class="fa fa-check-circle-o bg-danger"></i>
</div>
<span class="title">Service Call Alert</span>

</a>
</li>



<!-- Modal Form -->
<div id="servicenotification<?php echo $asd['id'];?>" class="modal-block modal-block-primary mfp-hide">
<section class="panel">
<form id="demo-form" class="form-horizontal mb-lg" method="post" novalidate="novalidate" action="<?php echo base_url();?>admin/servicecall/book_servicecall">
<header class="panel-heading">
<h2 class="panel-title">Service Call Details</h2>
</header>
<div class="panel-body">


<input type="hidden" name="id" value="<?php echo $asd['id'];?>">
<input type="hidden" name="ticketno" value="<?php echo $asd['ticketno'];?>">
<input type="hidden" name="leadid" value="<?php echo $asd['leadid'];?>">
<input type="hidden" name="customername" value="<?php echo $asd['customername'];?>">
<input type="hidden" name="companyname" value="<?php echo $asd['companyname'];?>">
<input type="hidden" name="mobileno" value="<?php echo $asd['mobileno'];?>">
<input type="hidden" name="address" value="<?php echo $asd['address'];?>">
<input type="hidden" name="servicetype" value="<?php echo $asd['servicetype'];?>">
<input type="hidden" name="complaince" value="<?php echo $asd['complaince'];?>">

<div class="form-group">
<label class="col-sm-4 control-label">Ticket No </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['ticketno'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Lead ID</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['leadid'];?></strong> </label>


</div>	

<div class="form-group">
<label class="col-sm-4 control-label">Branch</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['branch'];?></strong> </label>


</div>	

<div class="form-group">
<label class="col-sm-4 control-label">Customer Name</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['customername'];?></strong> </label>

</div>	

<div class="form-group">
<label class="col-sm-4 control-label">Company Name </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['companyname'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Mobile No</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['mobileno'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Address </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['address'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Service Type </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['servicetype'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Complaince Details</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd['complaince'];?></strong> </label>


</div>






</div>
<footer class="panel-footer">
<div class="row">
<div class="col-md-12 text-right">
<button class="btn btn-primary" type="submit">Book</button>
<button class="btn btn-default modal-dismiss">Cancel</button>
</div>
</div>
</footer>
</section>
</form>
</div>



<!--end modal-->	
<?php	
}
}
?>

<!-- <credit notificationdtart> -->

<?php
if($notifications3)
{

foreach ($notifications3 as $asd3) {



?>

<li>

<a class="modal-with-form" href="#creditnotification<?php echo $asd3['id'];?>">
<div class="image">
<i class="fa fa-check-circle-o bg-danger"></i>
</div>
<span class="title">Credit Amount Approval</span>

</a>
</li>


<!-- Modal Form -->
<div id="creditnotification<?php echo $asd3['id'];?>" class="modal-block modal-block-primary mfp-hide">
<section class="panel">
<form id="demo-form" class="form-horizontal mb-lg" method="post" novalidate="novalidate" action="<?php echo base_url();?>admin/notification/pay_credit">
<header class="panel-heading">
<h2 class="panel-title">Credit Amount Details</h2>
</header>
<div class="panel-body">

<?php

$leadid=$asd3['leadid'];
$quoinvno=$asd3['quoinvno'];

$collections=$this->db->where('leadid',$leadid)->where('quoinvno',$quoinvno)->where('confirm_status',1)->get('creditcollection')->result_array();

foreach ($collections as $rows) {

$marketi1=$this->db->where('marketingheadid',$rows['marketingheadid'])->get('marketinghead')->result_array();
foreach ($marketi1 as $e1) {
$marknames1=$e1['name'];
}

$salesi1=$this->db->where('salespersonid',$rows['salespersonid'])->get('salesperson')->result_array();
foreach ($salesi1 as $f1) {
$salesnames1=$f1['name'];
}

if($rows['marketingheadid']=='Admin')
{
$markname1='Admin';
}
else
{
$markname1=$marknames1;
}

if($rows['salespersonid']=='Admin')
{
$salname1='Admin';
}
elseif($rows['salespersonid']=='Marketing Head')
{
$salname1='Team Head';
}
else
{
$salname1=$salesnames1;
}


?>

<div class="col-md-6">

<div class="form-group">
<label class="col-sm-6 control-label">Team Head </label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $markname1;?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Sales Person</label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $salname1;?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Credit Type</label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd3['type'];?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Quotation/Invoice No</label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd3['quoinvno'];?></strong> </label>

</div>

</div>

<div class="col-md-6">

<div class="form-group">
<label class="col-sm-6 control-label">Lead Id </label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $rows['leadid'];?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Branch </label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $rows['branch'];?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Customer Name</label>
<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $rows['customername'];?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Total Amount </label>

<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $rows['totalamount'];?></strong> </label>

</div>

<div class="form-group">
<label class="col-sm-6 control-label">Balance Amount </label>

<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $rows['balanceamount'];?></strong> </label>

</div>

</div>
<?php }?>

<div class="col-md-12" style="border: 11px solid #C0D6FF;">

<div class="form-group col-md-6">
<label class="col-sm-6 control-label">Paid Amount</label>

<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd3['paidamount'];?></strong> </label>

</div>

<div class="form-group col-md-6">
<label class="col-sm-6 control-label">Remaining Amount</label>

<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd3['balanceamount'];?></strong> </label>

</div>

<div class="form-group col-md-6">
<label class="col-sm-6 control-label">Collection Date</label>

<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd3['paiddate'];?></strong> </label>

</div>

<div class="form-group col-md-6">
<label class="col-sm-6 control-label">Reason</label>

<label class="col-sm-6 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd3['reason'];?></strong> </label>

</div>

<input type="hidden" name="previousbalanceamount" id="previousbalanceamount" value="<?php echo $asd3['balanceamount'];?>" readonly="" class="form-control">

<input type="hidden" name="leadid" id="leadid" value="<?php echo $asd3['leadid'];?>" readonly="" class="form-control">

<input type="hidden" name="id" id="id" value="<?php echo $asd3['id'];?>" readonly="" class="form-control">

<input type="hidden" name="type" id="type" value="<?php echo $asd3['type'];?>" readonly="" class="form-control">

<input type="hidden" name="quoinvno" id="quoinvno" value="<?php echo $asd3['quoinvno'];?>" readonly="" class="form-control">

<input type="hidden" name="paidamount" value="<?php echo $asd3['paidamount'];?>" id="paidamount" required class="form-control">
<input type="hidden" name="balanceamount" value="<?php echo $asd3['balanceamount'];?>" id="balanceamount" readonly="" class="form-control">

</div>








</div>
<footer class="panel-footer">
<div class="row">
<div class="col-md-12 text-right">
<input class="btn btn-primary" value="Approvel" name="approve" type="submit">
<input class="btn btn-danger" value="Not Approvel" name="approve" type="submit">
<button class="btn btn-default modal-dismiss">Cancel</button>
</div>
</div>
</footer>
</section>
</form>
</div>



<!--end modal-->


<?php	
}
}
?>

<!-- <credit notificationdtart end> -->

<?php
if($notifications2)
{

foreach ($notifications2 as $asd2) {

?>
<li>

<a class="modal-with-form" href="#installnotification<?php echo $asd2['id'];?>">
<div class="image">
<i class="fa fa-check-circle-o bg-danger"></i>
</div>
<span class="title">Installation Alert</span>

</a>
</li>



<!-- Modal Form -->
<div id="installnotification<?php echo $asd2['id'];?>" class="modal-block modal-block-primary mfp-hide">
<section class="panel">
<form id="demo-form" class="form-horizontal mb-lg" method="post" novalidate="novalidate" action="<?php echo base_url();?>admin/installation/book_installation">
<header class="panel-heading">
<h2 class="panel-title">Installation Details</h2>
</header>
<div class="panel-body">


<input type="hidden" name="id" value="<?php echo $asd2['id'];?>">

<input type="hidden" name="leadid" value="<?php echo $asd2['leadid'];?>">
<input type="hidden" name="customername" value="<?php echo $asd2['customername'];?>">
<input type="hidden" name="companyname" value="<?php echo $asd2['companyname'];?>">
<input type="hidden" name="mobileno" value="<?php echo $asd2['mobileno'];?>">
<input type="hidden" name="address" value="<?php echo $asd2['address'];?>">
<input type="hidden" name="installationtype" value="<?php echo $asd2['installationtype'];?>">

<div class="form-group">
<label class="col-sm-4 control-label">Lead ID</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['leadid'];?></strong> </label>


</div>	

<div class="form-group">
<label class="col-sm-4 control-label">Branch</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['branch'];?></strong> </label>


</div>		

<div class="form-group">
<label class="col-sm-4 control-label">Customer Name</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['customername'];?></strong> </label>

</div>	

<div class="form-group">
<label class="col-sm-4 control-label">Company Name </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['companyname'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Mobile No</label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['mobileno'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">Address </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['address'];?></strong> </label>


</div>

<div class="form-group">
<label class="col-sm-4 control-label">installaion Type </label>
<label class="col-sm-8 control-label" style="text-align:left;">: &nbsp;<strong><?php echo $asd2['installationtype'];?></strong> </label>

</div>				

</div>
<footer class="panel-footer">
<div class="row">
<div class="col-md-12 text-right">
<button class="btn btn-primary" type="submit">Book</button>
<button class="btn btn-default modal-dismiss">Cancel</button>
</div>
</div>
</footer>
</section>
</form>
</div>



<!--end modal-->	
<?php	
}
}
?>
</ul>




</div>
</div>
</li>
</ul>

<span class="separator"></span>

<div id="userbox" class="userbox">
<a href="#" data-toggle="dropdown">
<figure class="profile-picture">
<img src="<?php echo base_url();?>/assets/images/!logged-user.jpg" alt="Joseph Doe" class="img-circle" data-lock-picture="<?php echo base_url();?>/assets/images/!logged-user.jpg" />
</figure>
<div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
<span class="name">ADMIN</span>

</div>

<i class="fa custom-caret"></i>
</a>

<div class="dropdown-menu">
<ul class="list-unstyled">
<li class="divider"></li>
<li>
<a role="menuitem" tabindex="-1" href="<?php echo base_url();?>admin/add_profile"><i class="fa fa-user"></i> My Profile</a>
</li>

<li>
<a role="menuitem" tabindex="-1" href="<?php echo base_url();?>login/logout"><i class="fa fa-power-off"></i> Logout</a>
</li>
</ul>
</div>
</div>
</div>
<!-- end: search & user box -->
</header>
<!-- end: header -->
<div class="inner-wrapper">
<!-- start: sidebar -->
<aside id="sidebar-left" class="sidebar-left">				
<div class="sidebar-header">
<div class="sidebar-title">AXIS GLOBAL
<?php //echo $companyname;?>
</div>
<div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
<i class="fa fa-bars" aria-label="Toggle sidebar"></i>
</div>
</div>

<div class="nano">
<div class="nano-content">
<nav id="menu" class="nav-main" role="navigation">
<ul class="nav nav-main">
<li  id="dashboard" class="">
<a href="<?php echo base_url();?>admin/dashboard">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Dashboard</span>
</a>
</li>
<!-- start of CRM Menu -->
<li id="crm" class="nav-parent">
<a>
<i class="fa fa-sign-out" aria-hidden="true"></i>
<span>CRM</span>
</a>
<ul class="nav nav-children">
<li  id="reports" class="">
<a href="<?php echo base_url();?>admin/add_lead">
<span>Add Lead</span>
</a>
</li>
<li id="reports" class="">
<a href="<?php echo base_url();?>admin/reports">
<span>Lead Reports</span>
</a>
</li>
<li id="reports" class="">
<a href="<?php echo base_url();?>admin/reports/followupreports">
<span>Followups</span>
</a>
</li>
<li id="reports" class="">
<a href="<?php echo base_url();?>admin/add_lead/transfer">
<span>Lead Transfer</span>
</a>
</li>
<li id="reports" class="">
<a href="<?php echo base_url();?>admin/add_lead/transferhistory">
<span>Transfer History</span>
</a>
</li>
<li id="reports" class="">
<a href="<?php echo base_url();?>admin/add_lead/analysis">
<span>Analysis Report</span>
</a>
</li>
<li id="reports" class="">
<a href="javascript:;">
<span>Settings</span>
</a>
</li>
</ul>
</li>
<!-- End of CRM Menu -->

<!-- start of Project Menu -->
<li id="Project" class="nav-parent">
<a>
<i class="fa fa-sign-out" aria-hidden="true"></i>
<span>Project</span>
</a>
<ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_project">
	<span>Add Project</span>
	</a>
	</li>
    <li  id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_bom">
	<span>Create BOM</span>
	</a>
	</li>
	<li  id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_bom/bom_list">
	<span>BOM List</span>
	</a>
	</li>	
	<li id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_bom/material_request">
	<span>Material Request</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Project Execution Report</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_project/project_mom_entry">
	<span>Project MOM Entry</span>
	</a>
	</li>	
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Daily MOM</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Expense Entry</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_project/project_file_location">
	<span>Project File Locations</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Create Task</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Task List</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Assign Task</span>
	</a>
	</li>
</ul>
</li>
<!-- End of Project Menu -->

<!-- Start of Accounts Menu -->
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Accounts</span>
</a>
<ul class="nav nav-children">
<li  id="reports" class="nav-parent">
<a href="javascript:;">
<span>Add Invoice</span>
</a>
	 <ul class="nav nav-children">
	 <li  id="reports" class="">
	 <a href="javascript:;">
	 <span>Direct Invoice / Service Invoice with Type Options</span>
	 </a>
	 </li>	
	 </ul>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Invoice Reports</span>
</a>   
</li>
<li  id="reports" class="nav-parent">
<a href="javascript:;">
<span>Purchase Order</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="javascript:;">
	<span>Supplier Purchase Order</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Customer Purchase Order</span>
	</a>
	</li>	
	</ul>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Party Statement</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Proforma Invoice</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Proforma Reports</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Sale GST Reports</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Receipt(Payment)</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Add Voucher (Receivabla & Payable)</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Voucher Reports</span>
</a>
</li>
<li  id="reports" class="">
<a href="javascript:;">
<span>Credit Note & Debit Note(Sales & Purchase Return)</span>
</a>
</li>
</ul>
</li>
<!-- End of Accounts Menu -->


<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Receipt Payment</span>
</a>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Service</span>
</a>
	<ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Service Entry</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Service Call Reports</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Service Quote</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Customer PO</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Service Proforma</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Service Assign</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>MOM Daily Reports</span>
	</a>
	</li>
	</ul>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Warranty Reports</span>
</a>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Inward</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Add Inward</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Inward Report</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Inward Pending</span>
	</a>
	</li>
	</ul>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>DC</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Add DC</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>DC Reports</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>DC Pending</span>
	</a>
	</li>
	</ul>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Expense</span>
</a>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Stock</span>
</a>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Reports</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Party Reports</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Expense Reports</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>MOM Reports</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Daily Activist</span>
	</a>
	</li>
	</ul>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>GRN</span>
</a>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>HRM</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_employee">
	<span>Create Employee</span>
	</a>	   
	</li>
	<li  id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_employee/employeelist">
	<span>Employee List</span>
	</a>	   
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Attendance</span>
	</a>	   
	</li>
    <li id="reports" class="nav-parent">
	<a href="javascript:;">
	<span>Leave Management System</span>
	</a>
	  <ul class="nav nav-children">
		<li  id="reports" class="">
		<a href="<?php echo base_url();?>admin/leave_request">
		<span>Create Leave Request</span>
		</a>
		</li>
		<li  id="reports" class="">
		<a href="<?php echo base_url();?>admin/leave_request/leave_request_list">
		<span>Leave Request List</span>
		</a>
		</li>
		<li id="reports" class="">
		<a href="<?php echo base_url();?>admin/holidays">
		<span>Holidays</span>
		</a>
		</li>	
	  </ul>
	</li>
    <li id="reports" class="nav-parent">
	<a href="javascript:;">
	<span>Requirement</span>
	</a>
	  <ul class="nav nav-children">
		<li  id="reports" class="">
		<a href="javascript:;">
		<span>Candidate</span>
		</a>
		</li>
		<li id="reports" class="">
		<a href="javascript:;">
		<span>Candidate List</span>
		</a>
		</li>
        <li id="reports" class="">
		<a href="javascript:;">
		<span>Vaccancy</span>
		</a>
		</li>		
	  </ul>
	</li>	
	</ul>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Asset Management</span>
</a>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>VMS</span>
</a>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>User Management</span>
</a>
    <ul class="nav nav-children">
	<!--<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Create Users</span>
	</a>
	</li>-->
	<li id="reports" class="">
	<a href="javascript:;">
	<span>Role</span>
	</a>
	</li>	
	</ul>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Task Management</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Team Task Assign / Individual Task</span>
	</a>
	</li>	
	</ul>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Party</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="Javascript:;">
	<span>Add Supplier</span>
	</a>
	</li>	
	</ul>
</li>
<li  id="dashboard" class="nav-parent">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>Master</span>
</a>
    <ul class="nav nav-children">
	<li  id="reports" class="">
	<a href="<?php echo base_url();?>admin/add_item">
	<span>Item Masters</span>
	</a>
	</li>
	<li id="reports" class="">
	<a href="javascript:;">
	<span>UOM</span>
	</a>
	</li>
    <li id="reports" class="">
	<a href="javascript:;">
	<span>Tax</span>
	</a>
	</li>
    <li id="reports" class="">
	<a href="javascript:;">
	<span>Payment Terms</span>
	</a>
	</li>
    <li id="reports" class="">
	<a href="javascript:;">
	<span>Validate Period</span>
	</a>
	</li>
	 <li class="master3">
	<a href="<?php echo base_url();?>admin/add_category">
	Add Category
	</a>
	</li>
	<li class="master4">
	<a href="<?php echo base_url();?>admin/add_subcategory">
	Add Sub Category
	</a>
	</li>

	<li class="master5">
	<a href="<?php echo base_url();?>admin/add_action">
	Add Action
	</a>
	</li>

	<li class="master6">
	<a href="<?php echo base_url();?>admin/add_purpose">
	Add Purpose
	</a>
	</li>
	</ul>
</li>
<li  id="dashboard" class="">
<a href="javascript:;">
<i class="fa fa-home" aria-hidden="true"></i>
<span>User Log</span>
</a>
</li>
<!-- <?php

$salesida='Admin';
$headida='Admin';

$urservices=$this->db->where('booksalespersonid',$salesida)->where('bookmarketingheadid',$headida)->where('notificationstatus',0)->where('complaincestatus',1)->get('servicecall')->result_array();
$counts=count($urservices);
$servicecallcount=count($notifications);
$counts1=$counts+$servicecallcount;
?>


<li id="servicecall" class="nav-parent">
<a>
<i class="fa fa-phone"></i>
<span>Service Calls</span>&nbsp;&nbsp;&nbsp;
<?php
if($urservices  || $notifications)
{
?>
<span class="badge" style="background-color:#0c5ead;"><?php echo $counts1;?></span>
<?php }?>
</a>
<ul class="nav nav-children">

<li class="servicecall1">
<a href="<?php echo base_url();?>admin/servicecall">
Book Service Call
</a>
</li>

<li class="servicecall2">
<a href="<?php echo base_url();?>admin/servicecall/servicecallreports">
Service Call Reports
</a>
</li>

<?php

if($notifications)
{

?>		

<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/service_notifications">
<span class="badge" style="background-color: #0c5ead;"><?php echo $servicecallcount;?></span>&nbsp;Service Call
</a>
</li>
<?php 
}

?>

<?php

if($urservices)
{

?>

<li class="servicecall3">
<a href="<?php echo base_url();?>admin/servicecall/pendingservice">
Pending Service 
&nbsp;
<?php
if($urservices)
{
?>
<span class="badge" style="background-color:#0c5ead;"><?php echo $counts;?></span>
<?php }?>
</a>
</li>
<?php }

else
{

}

?>








</ul>
</li>


<?php

$salesida1='Admin';
$headida1='Admin';

$urinstall=$this->db->where('salespersonid',$salesida1)->where('marketingheadid',$headida1)->where('notificationstatus',0)->where('installationstatus',1)->get('installation')->result_array();
$urinstallcounts=count($urinstall);

?>


<li id="installation" class="nav-parent">
<a>
<i class="fa fa-download"></i>
<span>Installation</span>&nbsp;&nbsp;&nbsp;
<?php
if($urinstall)
{
?>
<span class="badge" style="background-color: #0c5ead;"><?php echo $urinstallcounts;?></span>
<?php }?>


</a>
<ul class="nav nav-children">

<li class="installation1">
<a href="<?php echo base_url();?>admin/installation/installationreports">
Installation Reports
</a>
</li>

<?php

if($urinstall)
{

?>

<li class="installation2">
<a href="<?php echo base_url();?>admin/installation/pendinginstallation">
Pending Installation 
&nbsp;
<?php
if($urinstall)
{
?>
<span class="badge" style="background-color: #0c5ead;"><?php echo $urinstallcounts;?></span>
<?php }?>
</a>
</li>
<?php }

else
{

}

?>




</ul>
</li>

<li id="notificat" class="nav-parent">
<a>
<i class="fa fa-bell"></i>
<span>Notifications</span>&nbsp;&nbsp;&nbsp;<span class="badge" style="background: #0c5ead none repeat scroll 0% 0%;"><?php echo $count;?></span>


</a>
<ul class="nav nav-children">
<?php
if($notifications4)
{
$quotationcount=count($notifications4);
?>
<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/quotation_notifications">
<span class="badge" style="background-color: #0c5ead;"><?php echo $quotationcount;?></span>&nbsp;Quotation Approvel
</a>
</li>

<?php
}
if($notifications5)
{
$invoicecount=count($notifications5);
?>

<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/invoice_notifications">
<span class="badge" style="background-color: #0c5ead;"><?php echo $invoicecount;?></span>&nbsp;Invoice Approvel
</a>
</li>


<?php
}
if($notifications1)
{
$emicollectioncount=count($notifications1);
?>

<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/emi_notifications">
<span class="badge" style="background-color: #0c5ead; "><?php echo $emicollectioncount;?></span>&nbsp;EMI Collection Approvel
</a>
</li>

<?php
}		
if($notifications3)
{
$creditcollectioncount=count($notifications3);
?>
<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/credit_notifications">
<span class="badge" style="background-color: #0c5ead; "><?php echo $creditcollectioncount;?></span> &nbsp;Credit Collection Approvel
</a>
</li>

<?php
}		
if($notifications)
{
$servicecallcount=count($notifications);
?>		

<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/service_notifications">
<span class="badge" style="background-color: #0c5ead; "><?php echo $servicecallcount;?></span>&nbsp;Service Call
</a>
</li>
<?php 
}
if($notifications2)
{
$installationcount=count($notifications2);
?>		

<li class="notificat3">
<a href="<?php echo base_url();?>admin/notification/install_notifications">
<span class="badge" style="background-color: #0c5ead; "><?php echo $installationcount;?></span>&nbsp;Installation
</a>
</li>
<?php 
}?>	

</ul>
</li>
-->


<!--<li id="master" class="nav-parent">
<a>
<i class="fa fa-medium" aria-hidden="true"></i>
<span>Masters</span>
</a>
<ul class="nav nav-children">
<li class="master3">
<a href="<?php echo base_url();?>admin/add_category">
Add Category
</a>
</li>
<li class="master4">
<a href="<?php echo base_url();?>admin/add_subcategory">
Add Sub Category
</a>
</li>

<li class="master5">
<a href="<?php echo base_url();?>admin/add_action">
Add Action
</a>
</li>

<li class="master6">
<a href="<?php echo base_url();?>admin/add_purpose">
Add Purpose
</a>
</li>

<li class="master6">
<a href="<?php echo base_url();?>admin/add_lead/customer_reports">
Add Customer
</a>
</li>

</ul>
</li>


<li id="settings" class="nav-parent">
<a>
<i class="fa fa-wrench" aria-hidden="true"></i>
<span>Settings</span>
</a>
<ul class="nav nav-children">
<!--<li class="users1">
<a href="<?php echo base_url();?>admin/add_marketinghead">
Add  Dispatch User
</a>
</li>-->

<!--<li class="users1">
<a href="<?php echo base_url();?>admin/add_salesperson">
Add  User
</a>
</li>

<li class="settings5">
<a href="<?php echo base_url();?>admin/add_profile">
Profile
</a>
</li>


</ul>
</li> -->

<li id="reports" class="">
<a href="<?php echo base_url();?>login/logout">
<i class="fa fa-sign-out"></i>
<span>Sign Out</span>
</a>
</li>
</ul>
</nav>
</div>
</div>
</aside>
<!-- end: sidebar -->
<script type="text/javascript">
setTimeout(function(){
window.location.reload(1);
}, 1800000);
</script>

