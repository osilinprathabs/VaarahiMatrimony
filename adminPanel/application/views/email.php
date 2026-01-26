<?php foreach ($email as $k) ?>
<!doctype html>
<html class="fixed">
<head>
	<link href="<?php echo base_url();?>assets/stylesheets/nifty.min.css" rel="stylesheet">
</head>
<body>
	<section class="body">		
		<?php $this->load->view('includes/header');?>
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>Email Setup</h2>
			</header>
			<div class="panel">
				<div class="panel-body">
					<div class="tab-base tab-stacked-left">
						<!--Nav tabs-->
						<ul class="nav nav-tabs" style="width: 145px;">
							<li>
								<a data-toggle="tab" href="#tab-1">Password Reset Email</a>
							</li>
							<li>
								<a data-toggle="tab" href="#tab-2">Package Purchase Email</a>
							</li>
							<li>
								<a data-toggle="tab" href="#tab-3">Account Opening Email</a>
							</li>
							<li>
								<a data-toggle="tab" href="#tab-4">Account Opening From User Email. When Member Approval Active</a>
							</li>

							<li>
								<a data-toggle="tab" href="#tab-7">Member Registration Email To Admin</a>
							</li>
							<li>
								<a data-toggle="tab" href="#tab-5">Staff Account Add Email</a>
							</li>
							<li>
								<a data-toggle="tab" href="#tab-6">Member Approval Email</a>
							</li>
						</ul>
						<!--Tabs Content-->
						<div class="tab-content">
							<div id="tab-1" class="tab-pane fade  in">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>email_setup/password_reset_email">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="pwd_reset_sub" value="<?php echo $k->pwd_reset_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="pwd_reset_body" style="height: 380px;"><?php echo $k->pwd_reset_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary ">Submit</button>
										</div>
									</div>
								</form>
							</div>
							<div id="tab-2" class="tab-pane fade">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>admin/email_setup/package_purchase_email">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="package_sub" value="<?php echo $k->package_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="package_body" style="height: 380px;"><?php echo $k->package_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary">Submit</button>
										</div>
									</div>
								</form>
							</div>
							<div id="tab-3" class="tab-pane fade">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>admin/email_setup/account_opening_email">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="acc_sub" value="<?php echo $k->acc_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="acc_body" style="height: 380px;"><?php echo $k->acc_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary ">Submit</button>
										</div>
									</div>
								</form>
							</div>
							<div id="tab-4" class="tab-pane fade">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>admin/email_setup/account_opening_from_admin_email">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="acc_byadmin_sub" value="<?php echo $k->acc_byadmin_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="acc_byadmin_body" style="height: 380px;"><?php echo $k->acc_byadmin_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary ">Submit</button>
										</div>
									</div>
								</form>
							</div>
							<div id="tab-7" class="tab-pane fade">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>admin/email_setup/member_registration_email_to_admin">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="member_sub" value="<?php echo $k->member_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="member_body" style="height: 380px;"><?php echo $k->member_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary ">Submit</button>
										</div>
									</div>
								</form>
							</div>
							<div id="tab-5" class="tab-pane fade">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>admin/email_setup/staff_add_email">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="staff_sub" value="<?php echo $k->staff_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="staff_body" style="height: 380px;"><?php echo $k->staff_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary ">Submit</button>
										</div>
									</div>
								</form>
							</div>
							<div id="tab-6" class="tab-pane fade">
								<form class="form-horizontal" id="email_setup_form" method="POST" action="<?php echo base_url();?>admin/email_setup/member_approval_email">
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Subject</b>
										</label>
										<div class="col-sm-8 col-sm-offse">
											<input type="text" name="member_approve_sub" value="<?php echo $k->member_approve_sub;?>" placeholder="" class="form-control" >
										</div>
									</div>
									<div class="form-group btm_border">
										<label class="col-sm-2 control-label" for="email_setup"><b>Email Body</b>
										</label>
										<div class="col-sm-8">
											<textarea rows="15" class="form-control textarea" data-height="100" name="member_approve_body" style="height: 380px;"><?php echo $k->member_approve_body ;?></textarea>
											<br>
											<span class="text-danger">**N.B : Do Not Change The Variables Like [[ ____ ]].**</span>
										</div>
									</div>
									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-9">
											<button type="submit" class="btn btn-primary">Submit</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>		
		</section>
	</section>
</body>
</html>
<script type="text/javascript">
	$(document).ready(function(){
		$( "#config" ).addClass( "nav-expanded" );
        $('.email').addClass("nav-active");
	});
</script>