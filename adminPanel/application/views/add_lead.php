<?php
    $profilesgetdata=$this->db->get('login')->result_array();
    foreach ($profilesgetdata as $key => $profilesgetdatas) {
      $companyname=$profilesgetdatas['companyname'];
      $companylogo=$profilesgetdatas['companylogo'];
    }
?>
<!doctype html>
<html class="fixed">
	<head>
		<!-- Basic -->
		<meta charset="UTF-8">
		<title>Customer | <?php echo $companyname;?></title>
		<meta name="keywords" content="HTML5 Admin Template" />
		<meta name="description" content="Porto Admin - Responsive HTML5 Template">
		<meta name="author" content="okler.net">
		<!-- Mobile Metas -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<!-- Web Fonts  -->
		<link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">
		<!-- Vendor CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/font-awesome/css/font-awesome.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/css/datepicker3.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/jquery-datatables-bs3/assets/css/datatables.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/select2/select2.css" />
		<!-- Theme CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme.css" />
		<!-- Skin CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/skins/default.css" />
		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme-custom.css">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/autocomplete/jquery-ui.css">
		<!-- Head Libs -->
		<script src="<?php echo base_url();?>assets/vendor/modernizr/modernizr.js"></script>
	</head>
	<body>
		<section class="body">		
				<?php $this->load->view('admin/includes/header');?>
				<section role="main" class="content-body">
					<header class="page-header">
						<h2>ADD Lead</h2>						
					</header>
					<?php $msg = $this->session->flashdata('msg'); if((isset($msg)) && (!empty($msg))) { ?>
				<div class="alert alert-success">
				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
						<?php print_r($msg);?>						
				</div>
				<?php }?>	
                <?php $msg = $this->session->flashdata('msg1'); if((isset($msg)) && (!empty($msg))) { ?>     
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
				<?php print_r($msg);?>			
				</div>
				<?php }?>
					<!-- start: page -->
					<div class="row">
					<form id="form" method="post" action="<?php echo base_url();?>admin/add_lead/leadadd" class="form-horizontal">
								<section class="panel">
					<section class="panel followups">
							<header class="panel-heading" style="border: 1px solid #0066b3; background: #0066b3 none repeat scroll 0% 0%;">										
							  <h2 class="panel-title" style="color: white; font-weight: bold;">Lead Information</h2>										
							</header>				
					   <div class="panel-body" style="border: 1px solid #0066b3;">
							<div class="col-md-12">
								<div class="col-md-6">
								        <div class="form-group">
											<label class="col-sm-3 control-label">Customer </label>
											<div class="col-sm-9">
												<input type="radio" id="newcus"  name="cus"  required class="input-xxxlarge" value="newcustomer" checked/>New Customer
                                                <input type="radio" id="oldcus" name="cus"  required class="input-xxxlarge"  value="oldcustomer"/>Old Customer &nbsp;&nbsp;
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Label Id </label>
											<div class="col-sm-9">
												<input type="text" id="labelid" name="labelid" autocomplete="off" class="form-control" placeholder="" readonly value="<?php echo $leadid; ?>" />												
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Client Name<span class="required">*</span></label>
											<div class="col-sm-9">
												<input type="text" name="clientname" required id="clientname" autocomplete="off" onkeypress="return lettersOnly(event)" class="form-control" placeholder="" />
												<input type="text" name="customerid" id="customerid" />
											</div>
										</div>																				
                                        <div class="clear"></div>
										<div class="form-group">
										<?php $referby=$this->db->where('status',1)->get('referby')->result_array(); ?>
											<label class="col-sm-3 control-label">Referred By <span class="required">*</span></label>
											<div class="col-sm-9">
												<select id="referredby" name="referredby" class="form-control" required="">
												<option value="">Select Referred By</option>												
													<?php 
													foreach ($referby as $row) {
													?>
													<option value="<?php echo $row['referby'];?>"><?php echo $row['referby'];?></option>
													<?php } ?>
												</select>																								
											</div>
										</div>

										<?php $category=$this->db->where('status',1)->get('category')->result_array(); ?>
										<div class="form-group">
											<label class="col-sm-3 control-label">Category <span class="required">*</span></label>
											<div class="col-sm-9">
												<select id="category" name="category"  class="form-control" required="">
													<option value="">Select Category</option>
													<?php 
													foreach ($category as $row) {
													?>
													<option value="<?php echo $row['category'];?>"><?php echo $row['category'];?></option>
													<?php } ?>
												</select>
												<label class="error" for="company"></label>
											</div>
										</div>
								
										<!--<div class="form-group">
											<label class="col-sm-3 control-label">Address <span class="required">*</span></label>
											<div class="col-sm-9">
												<textarea name="address" id="address" rows="5" class="form-control" placeholder="" required></textarea>
											</div>
										</div>-->
										<div class="form-group">
											<label class="col-sm-3 control-label">Address 1 <span class="required">*</span></label>
											<div class="col-sm-9">
												<input type="text" id="address1" name="address1" class="form-control" placeholder="" required />
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Address 2 <span class="required">*</span></label>
											<div class="col-sm-9">
												<input type="text" id="address2" name="address2" class="form-control" placeholder="" required />
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Address 3 <span class="required">*</span></label>
											<div class="col-sm-9">
												<input type="text" id="address3" name="address3" class="form-control" placeholder="" required />
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Mobile Primary <span class="required">*</span></label>
											<div class="col-sm-9">
												<input type="text" id="primarymobile" name="primarymobile" class="form-control" placeholder="" onkeypress="return isNumber(event)" maxlength="10" required />
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Mobile Secondary</label>
											<div class="col-sm-9">
												<input type="text" id="secondarymobile" maxlength="10" name="secondarymobile" class="form-control" onkeypress="return isNumber(event)" placeholder="" />
											</div>
										</div>
								</div>

								<div class="col-md-6">

									<div class="form-group">
											<label class="col-sm-3 control-label">Email </label>
											<div class="col-sm-9">
												<div class="input-group">
													<span class="input-group-addon">
														<i class="fa fa-envelope"></i>
													</span>
													<input type="email" id="email" name="email" class="form-control" placeholder="" />
												</div>
											</div>											
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Company Name<span class="required">*</span></label>
											<div class="col-sm-9">
												<input type="text" id="companyname" name="companyname" required class="form-control" placeholder="" />												 
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Web Site</label>
											<div class="col-sm-9">
												<input type="url" id="website" name="website" class="form-control" placeholder="" />
												 <span class="help-block"> e.g: http://www.demo.com or http://demo.com </span>
											</div>
										</div>
                                        <div class="form-group">
											<label class="col-sm-3 control-label">Landline</label>
											<div class="col-sm-9">
												<input type="text" id="landline" onkeypress="return isNumber(event)" name="landline" class="form-control" placeholder="" />
											</div>
										</div>										
										<div class="form-group">
											<label class="col-sm-3 control-label">GST</label>
											<div class="col-sm-9">
												<input type="text" id="gstno" name="gstno" required class="form-control" placeholder="" />
											</div>
										</div>										

										<div class="form-group">
											<label class="col-sm-3 control-label">Pan No</label>
											<div class="col-sm-9">
												<input type="text" id="panno"  name="panno" class="form-control" placeholder="" />
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label">Skype ID</label>
											<div class="col-sm-9">
												<input type="text" id="skypeid" name="skypeid" class="form-control" placeholder="" />
											</div>
										</div>
										
										<div class="form-group">
											<label class="col-sm-3 control-label">Industries</label>
											<div class="col-sm-9">
												<input type="text" id="industrys" name="industrys" class="form-control" placeholder="" />
											</div>
										</div>
										
										<div class="form-group">
											<label class="col-sm-3 control-label">Remarks</label>
											<div class="col-sm-9">
												<input type="text" id="remarks" name="remarks" class="form-control" placeholder="" />
											</div>
										</div>

										<div class="form-group">
										<?php $leadstatus=$this->db->where('status',1)->get('leadstatus')->result_array(); ?>
											<label class="col-sm-3 control-label">Lead Status</label>
											<div class="col-sm-9">
												<select id="leadstatus" name="leadstatus" class="form-control" required="">
												<option value="">Select Lead Status</option>												
													<?php 
													foreach ($leadstatus as $row) {
													?>
													<option value="<?php echo $row['leadstatus'];?>"><?php echo $row['leadstatus'];?></option>
													<?php } ?>
												</select>																								
											</div>
										</div>
								</div>							
							</div>
							<div class="clear-fix"></div>
							<!-- Additional Contact Info -->
                            <div class="table-responsive">
							<h4>Additional Contact Info</h4>
							  <table class="table" id="myTable">								
								<tbody>
								<tr>
									<td><input type="text" name="addname[]" id="addname" class="addname_class form-control" data-id="0" data-tablename="" placeholder="Name"></td>												                
									<td><input type="text" name="adddesignation[]" id="adddesignation0" value="" class="form-control" placeholder="Designation"></td>                 
									<td><input type="text" name="addmobile[]" id="addmobile0" value="" class="form-control" placeholder="Mobile No"></td>
									<td><input type="text" name="addemail[]" id="addemail0" value="" class="form-control" placeholder="Email ID"></td>
									<td>&nbsp;</td>
								</tr>
								</tbody>
								<tbody id="append"></tbody> 
							  </table> 
							  <div class="col-sm-offset-11">
							    <button type="button" class="btn btn-info add pull-right" id="add"><i class="fa fa-plus"></i></button>
							    <input type="hidden" id="hide" value="1">
							  </div>   
						  </div>	
                          <!-- Additional Contact Info -->						  
						</div>
                        </section>
						<section class="panel followups">
							<header class="panel-heading" style="border: 1px solid #0066b3; background: #0066b3 none repeat scroll 0% 0%;">										
							  <h2 class="panel-title" style="color: white; font-weight: bold;">Follow Up Information</h2>										
							</header>									
					       <div class="panel-body" style="border: 1px solid #0066b3;">
							<div class="col-md-12">
										<div class="col-md-3">
								       <div class="form-group">
											<label class="col-md-12 control-label" style="text-align: left;">Follow Up Date <span class="required">*</span></label>
											<div class="clear-fix">	</div>
											<div class="col-md-12">
												<input type="text" name="followupdate"  id="followupdate" class="form-control" required placeholder="" />
											</div>
										</div>
										</div>
									

										<div class="col-md-3">
										<div class="form-group">
											<label class="col-md-12 control-label" style="text-align: left;">Action <span class="required">*</span></label>
											<div class="clear-fix"></div>
											<div class="col-md-12">
											<?php
										$action=$this->db->where('status',1)->get('action')->result_array();

										$purpose=$this->db->where('status',1)->get('purpose')->result_array();
										?>
												<select id="action" name="action" class="form-control" required="">
													<option value="">Select Action</option>
													<?php foreach ($action as $row3) {?>
													<option value="<?php echo $row3["action"];?>"><?php echo $row3["action"];?></option>
													<?php
													}
													?>
												</select>
												<label class="error" for="company"></label>
											</div>
										</div>
										</div>

										<div class="col-md-3">
										<div class="form-group">
											<label class="col-md-12 control-label" style="text-align: left;">Purpose <span class="required">*</span></label>
											<div class="clear-fix"></div>
											<div class="col-md-12">
												<select id="purpose" name="purpose" class="form-control" required="">
													<option value="">Select Purpose</option>
													<?php foreach ($purpose as $row3) {?>
													<option value="<?php echo $row3["purpose"];?>"><?php echo $row3["purpose"];?></option>
													<?php
													}
													?>
												</select>
												<label class="error" for="company"></label>
											</div>
										</div>
										</div>

									<div class="col-md-3">	
									<div class="form-group">
											<label class="col-md-12 control-label" style="text-align: left;">Timer <span class="required">*</span></label>
											<div class="clear-fix"></div>
											<div class="col-md-12">
												<input type="text" name="time" id="" data-plugin-timepicker  class="form-control" placeholder="" />
											</div>
										</div>
										</div>
										<div class="clear-fix"></div>

										<div class="form-group">
											<label class="col-md-12 control-label" style="text-align: left;">Reason <span class="required">*</span></label>
											<div class="clear-fix"></div>
											<div class="col-md-12">
												<textarea name="reason" id="reason" rows="5" class="form-control" placeholder="" required></textarea>
											</div>
										</div>
							</div>
							</div>
							</section>
									<footer class="panel-footer">
										<div class="row">
											<div class="col-sm-9 col-sm-offset-3 text-center" style="margin-left: 11%;" >
												<button class="btn btn-primary">Submit</button>
												<button type="reset" class="btn btn-default">Reset</button>
											</div>
										</div>
									</footer>
								</section>
							</form>																
					</div>					
				</section>
			</div>			
		</section>
		<style>
		 .anch{
			padding: 4px;
			font-size: 15px;
			border: 1px solid rgb(174, 31, 227);
			border-radius: 3px; 
			background: rgb(174, 31, 227) none repeat scroll 0% 0%; 
			color: white;
			font-weight: bold; 
			text-decoration: none;

	      }
	      .anch:hover,.anch:focus
	      {
	      	padding: 4px;
			font-size: 15px;
			border: 1px solid rgb(174, 31, 227);
			border-radius: 3px; 
			background: rgb(174, 31, 227) none repeat scroll 0% 0%; 
			color: white;
			font-weight: bold; 
			text-decoration: none;
	      }
		</style>

		<!-- Vendor -->
		<script src="<?php echo base_url();?>assets/vendor/jquery/jquery.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/nanoscroller/nanoscroller.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap-timepicker/js/bootstrap-timepicker.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>

			<!-- Specific Page Vendor -->
		<script src="<?php echo base_url();?>assets/vendor/jquery-validation/jquery.validate.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/forms/examples.validation.js"></script>

		<!-- Examples -->
		
		<script src="<?php echo base_url();?>assets/vendor/bootstrap-multiselect/bootstrap-multiselect.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/select2/select2.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables/media/js/jquery.dataTables.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables/extras/TableTools/js/dataTables.tableTools.min.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables-bs3/assets/js/datatables.js"></script>
		
	<script src="<?php echo base_url();?>assets/vendor/ios7-switch/ios7-switch.js"></script>
		<!-- Theme Base, Components and Settings -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.js"></script>
		
		<!-- Theme Custom -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.custom.js"></script>
		
		<!-- Theme Initialization Files -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.init.js"></script>


<script type="text/javascript" src="<?php echo base_url();?>assets/multiselect/js/bootstrap-select.js"></script>
<!-- Examples -->
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.default.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.row.with.details.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.tabletools.js"></script>

		<script src="<?php echo base_url();?>assets/javascripts/ui-elements/examples.modals.js"></script>
		<script type="text/javascript">
	$(document).ready(function(){
		$( "#crm" ).addClass( "nav-expanded" );
        $('.crm1').addClass("nav-active");
		$('.add').click(function(){
		  var start=$('#hide').val();
		  var total=Number(start)+1;
		  $('#hide').val(total);
		  var tbody=$('#append');
		  $('<tr><td><input class="addname_class form-control" data-id="'+total+'" parsley-trigger="change" id="addname'+total+'" type="text" name="addname[]" value="" placeholder="Name"></td><td><input class="form-control" id="adddesignation'+total+'" type="text" name="adddesignation[]"  autocomplete="off" placeholder="Designation"></td><td><input class="form-control" id="addmobile'+total+'" type="text" parsley-trigger="change" name="addmobile[]" autocomplete="off" value="" placeholder="Mobile No"></td>'
			+'<td><input class="form-control"  id="addemail'+total+'" type="text" name="addemail[]" autocomplete="off" placeholder="Email Id"></td>'
			+'<td><button type="button" class="btn btn-danger remove"> <i class="fa fa-remove"></i></button></td></tr>').appendTo(tbody);
		  
		  $('.remove').click(function(){
			$(this).parents('tr').remove();						
		  });
	   });
	});
</script>

<script language="JavaScript" type="text/javascript">

function ontime() {
  now=new Date();
  hour=now.getHours();
  min=now.getMinutes();
  sec=now.getSeconds();

if (min<=9) { min="0"+min; }
if (sec<=9) { sec="0"+sec; }
if (hour>12) { hour=hour-12; add="pm"; }
else { hour=hour; add="am"; }
if (hour==12) { add="pm"; }

$("#time").val (((hour<=9) ? "0"+hour : hour) + ":" + min + ":" + sec + " " + add);
$("#endtime").val (((hour<=9) ? "0"+hour : hour) + ":" + min + ":" + sec + " " + add);





setTimeout("ontime()", 1000);
}
window.onload = ontime;


//number..........................
function isNumber(evt) {
  evt = (evt) ? evt : window.event;
  var charCode = (evt.which) ? evt.which : evt.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57)) {
    return false;
  }
  return true;
}
function lettersOnly(evt) {
       evt = (evt) ? evt : event;
       var charCode = (evt.charCode) ? evt.charCode : ((evt.keyCode) ? evt.keyCode :
          ((evt.which) ? evt.which : 0));
       /*if (charCode > 31 && (charCode < 65 || charCode > 90) &&
          (charCode < 97 || charCode > 122 && charcode !=0)) */
	    if(!(charCode >= 65 && charCode <= 120) && (charCode != 32 && charCode != 0))
	   {
          //alert("Enter letters only.");
          return false;
       }
       return true;
     }

function upload_excel()
    {
     
$('#excelmodal_form').modal('show'); // show bootstrap modal




}

</script> 

<script type="text/javascript">
	$(document).ready(function(){
		/*$('.floww').click(function(){
			 if ($('#followup').is(':checked'))
			 {
			 	$('.followups').show('slow');		 	
			 }
			 else
			 {
			 	$('.followups').hide('slow');
			 	$('#followupdate').val('');
				$('#action').val('');
				$('#purpose').val('');
				$('#time').val('');
				$('#reason').val('');
			 }
		});*/
    $('#followupdate').datepicker({
        format: "dd/mm/yyyy",
        autoclose: true,
        todayHighlight: true
    });
	});
</script>

<script type="text/javascript">
	$(document).ready(function(){		
		$("#category").change(function(){
			var category=$('#category').val();
			$.post('<?php echo base_url();?>admin/add_lead/addsubcategory',{'category':category},function(data){

				$('.subcat').html(data);

			});

		});
       $("#state").change(function(){
			var state=$('#state').val();
			$.post('<?php echo base_url();?>admin/add_lead/getCities',{'state':state},function(data){
				$('.states').html(data);
			});
		});
		//refferedby change function------------

		$("#referredby").change(function(){
			var referredby=$('#referredby').val();

			if(referredby=='Others' || referredby=='Old customer')
			{
				$('#referred').show('slow');
				$('#referred').val('');
			}
			else
			{
				$('#referred').hide('slow');
				$('#referred').val('');
			}

		});	
		//----------------------------

		//autocomplete ----itemname-----------------
	$( "#referred").autocomplete({

	        source: function(request, response) {
	          $.ajax({ 
	            url: "<?php echo base_url();?>admin/add_lead/searchcustomer",
	            data: { referred: $("#referred").val()},
	            dataType: "json",
	            type: "POST",
	            success: function(data){              
	    // alert(data);
	    response(data);
	    }    
	    });
	        },
	      });

	//-------------------------------------
		$('#oldcustomer').change(function(){
				$('#form')[0].reset();
			});
        $('input[type=radio][name=cus]').change(function() {
          var value = this.value;
		  if(value == 'oldcustomer'){
			$("#newcus").removeAttr('checked');
            $("#oldcus").attr('checked', 'checked');
			$( "#companyname").autocomplete({
				            source: function(request, response){
								if ($("#oldcus").prop("checked")) {
								   var oldcustomer = 'true';
								}else{
								   var oldcustomer = 'false';
								}								
								$.ajax({ 
								url: "<?php echo base_url();?>admin/add_lead/searcholdcompany",
								data: { companyname: $("#companyname").val(),oldcustomer:oldcustomer},
								dataType: "json",
								type: "POST",
								success: function(data){              																		
								  response(data);						        
								}    
								});
				    	    },							
						    });
		  }else{
		    $("#oldcus").removeAttr('checked');
            $("#newcus").attr('checked', 'checked');
		  }
        });	
	//autocomplete ----oldcustomer-----------------

				
							
							/*$( "#companyname" ).autocomplete({
			                source: function(request, response){
				            $.ajax({ 
					           url: "<?php echo base_url();?>admin/add_lead/searcholdcompany",
					           data: { keyword: $("#companyname").val()},
					           dataType: "json",
					           type: "POST",
					           success: function(data){              
						          response(data);
					           }    
				            });
			                },
		                    });*/


	      

	//-------------------------------------

	//autocomplete ----oldcustomer-----------------

				
							$( "#contactperson").autocomplete({
				        source: function(request, response) {
				        	
				          $.ajax({ 
				            url: "<?php echo base_url();?>admin/add_lead/searcholdperson",
				            data: { contactperson: $("#contactperson").val(),oldcustomer:$('#oldcustomer').is(':checked')},
				            dataType: "json",
				            type: "POST",
				            success: function(data){      						  											
						      response(data);						        
						    }    
						    });
				    
						      },
						       });




	//-------------------------------------

			 $('#companyname').blur(function(){
			 	if($('#oldcus').is(':checked'))
			 	{
				 	var companyname=$('#companyname').val();
				 	  $.post('<?php echo base_url();?>admin/add_lead/getdetails',{'companyname':companyname},function (data){

			            var obj=jQuery.parseJSON(data);
			            $('#companyname').val(obj.companyname);
						$('#customerid').val(obj.customerid);
						$('#clientname').val(obj.contactperson);						
						$('#referredby').val(obj.referredby);
						$('#category').val(obj.category);
						$('#address1').val(obj.address1);
						$('#address2').val(obj.address2);
						$('#address3').val(obj.address3);
						$('#email').val(obj.email);
						$('#website').val(obj.website);
						$('#gstno').val(obj.gstno);
						$('#primarymobile').val(obj.mobile_primary);
			           
				 });

			} 	  

			});

			  $('#contactperson').blur(function(){
			 	if($('#oldcustomer').is(':checked'))
			 	{
				 	var contactperson=$('#clientname').val();
				 	  $.post('<?php echo base_url();?>admin/add_lead/getdetailss',{'contactperson':contactperson},function (data){

			            var obj=jQuery.parseJSON(data);
			            $('#companyname').val(obj.companyname);
						$('#customerid').val(obj.customerid);
						$('#contactperson').val(obj.contactperson);						
						$('#referredby').val(obj.referredby);
						$('#category').val(obj.category);
						$('#address1').val(obj.address1);
						$('#address2').val(obj.address2);
						$('#address3').val(obj.address3);
						$('#email').val(obj.email);
						$('#website').val(obj.website);
						$('#gstno').val(obj.gstno);
						$('#primarymobile').val(obj.mobile_primary);					
			           
				 });

			} 	  

			});

			   $('#oldcustomer').change(function(){
			 	if($('#oldcustomer').is(':checked'))
			 	{
			 		$('#odcustomer').val(1);
			 	} 
			 	else
			 	{
			 		$('#odcustomer').val(0);
			 	}	  

			});

			 $('form').submit(function(e){
                 $('#submits').attr('disabled', 'disabled');
                
            });	


	});


</script>

<script src="<?php echo base_url();?>assets/autocomplete/jquery-ui.js"></script>
</body>
</html>