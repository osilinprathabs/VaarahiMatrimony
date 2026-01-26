<!DOCTYPE html>
<html class="fixed">
<head></head>
<body>
	<section class="body">		
		<?php $this->load->view('includes/header');?>
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>Plans</h2>
			</header>
			<!-- start: page -->
			<section class="panel">
				<header class="panel-heading">
					<h4><strong>Add New Package</strong></h4>
				</header>
				<div class="panel-body ">
					<form  method="POST" id="form" class="form-horizontal" enctype='multipart/form-data' action="<?php echo base_url();?>plans/ajax_add">
						<div class="col-md-12">
							<div class="col-md-1"></div>
							<div class="col-md-8">
								<div class="form-group">
									<label class="control-label col-md-3">Package Name</label>
									<div class="col-md-9">                               
										<input type="text" name="name" id="name" placeholder="Package Name" class="form-control">
										<span class="help-block"></span>
										<div class="valid"></div>     
									</div>
								</div>
								<div class="form-group">
									<label class="control-label col-md-3">Validity (Days)</label>
									<div class="col-md-9">
										<input name="validity" id="validity"  onkeypress="return isNumber(event)" placeholder="Validity" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
									<div class="form-group">
									<label class="control-label col-md-3">Amount</label>
									<div class="col-md-9">
										<input name="amount" id="amount"   placeholder="Amount" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								<div class="form-group">
									<label class="control-label col-md-3">Premium List</label>
									<div class="col-md-9">
										<select class="form-control" name="premium_list" id="premium_list">
										    <option>Select</option>
										    <option value="Yes">Yes</option>
										    <option value="No">No</option>
										</select>
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								<div class="form-group">
									<label class="control-label col-md-3">Contact Credits</label>
									<div class="col-md-9">
										<input name="mobileno" id="mobileno"   placeholder="Mobile No" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								<div class="form-group">
									<label class="control-label col-md-3">Express Interest</label>
									<div class="col-md-9">
										<input name="interest" onkeypress="return isNumber(event)" id="interest"   placeholder="Express Interest" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								<!--<div class="form-group">-->
								<!--	<label class="control-label col-md-3">Direct Messages</label>-->
								<!--	<div class="col-md-9">-->
								<!--		<input name="messages" id="messages"   placeholder="Direct Messages" class="form-control" type="text">-->
								<!--		<span class="help-block"></span>-->
								<!--		<div class="valid"></div>-->
								<!--	</div>-->
								<!--</div>-->
								<div class="form-group">
									<label class="control-label col-md-3">Star Matching</label>
									<div class="col-md-9">
										<input name="star_matching" id="star_matching"  placeholder="Star Matching" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								<div class="form-group">
									<label class="control-label col-md-3">Receive Interest</label>
									<div class="col-md-9">
										<input name="receive_interest" id="receive_interest"  placeholder="Receive Interest" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								
								<div class="form-group">
									<label class="control-label col-md-3"></label>
									<div class="col-md-9">
										<input name="shortlist_profile" id="shortlist_profile"  placeholder="Shortlist Profile" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								<div class="form-group">
									<label class="control-label col-md-3"></label>
									<div class="col-md-9">
										<input name="unlimited_profile_access" id="unlimited_profile_access"  placeholder="Unlimited Profile Access" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								<div class="form-group">
									<label class="control-label col-md-3"></label>
									<div class="col-md-9">
										<input name="priority_search" id="priority_search"  placeholder="priority In Search Result" class="form-control" type="text">
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
								
								
								<div class="form-group">
									<label class="control-label col-md-3">Package Image</label>
									<div class="col-md-9">
										<input name="image" id="image" class="form-control" type="file">
										<span class="help-block"></span>
									</div>
								</div>
							</div>
							<div class="col-md-3"></div>
						</div>
						<br>
						<br>
						<div align="center">
							<button type="submit" id="btnSave" class="btn btn-primary">Save</button>
							<button type="button" class="btn btn-danger" onclick="history.back()">Cancel</button>
						</div>
					</form>
				</div>
			</section>
			<!-- end: page -->
		</section>
	</div>
</section>
</body>
</html>
<script type="text/javascript">
	$(document).ready(function(){
		$( "#plans" ).addClass( "nav-expanded" );
		$('.plans').addClass("nav-active");
	});
	function isNumber(evt) {
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		if (charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	}
</script>