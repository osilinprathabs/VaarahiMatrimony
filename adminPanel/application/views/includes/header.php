<!-- Web Fonts  -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/jquery-datatables/media/css/jquery.dataTables.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap/css/bootstrap.css" />

		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/font-awesome/css/font-awesome.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/css/datepicker3.css" />

		<!-- Specific Page Vendor CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/jquery-ui/css/ui-lightness/jquery-ui-1.10.4.custom.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/bootstrap-multiselect/bootstrap-multiselect.css" />
		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/morris/morris.css" />

		<!-- Theme CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme.css" />

		<!-- Skin CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/skins/default.css" />

		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/stylesheets/theme-custom.css">

		<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/elusive-icons/css/elusive-webfont.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/plugins/select2/css/select2.min.css">   
        <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/vendor/select2/select2.css"> 
		
        <!--  fancy box css--> 
       <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/fancybox/jquery-fancybox.css"> 

		
		
<header class="header">
	<div class="logo-container">
		<a href="<?php echo base_url();?>admin/dashboard" class="logo">

			<!--<b style="font-size:25px;">DEMO CRM</b>-->
			<!--<img src="<?php echo base_url();?>upload/<?php //echo $companylogo;?>" height="55" alt="Porto Admin"  style="margin-top: -11px;"/>-->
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
			<span style="font-size: 15px;color: #434A62; ;"><b><i>Last Login : <?php echo $this->session->userdata('lastlogin');?></i></b></span>

			<?php } ?>	
			<span class="separator"></span>


			<span class="separator"></span>

			<div id="userbox" class="userbox">
				<a href="#" data-toggle="dropdown">
					<figure class="profile-picture">
						<img src="<?php echo base_url();?>/assets/images/!logged-user.jpg" alt="Joseph Doe" class="img-circle" data-lock-picture="<?php echo base_url();?>/assets/images/!logged-user.jpg" />
					</figure>
					<div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
						<span class="name" style="text-transform:uppercase;"><?php echo $this->session->userdata('user_id'); ?></span>

					</div>

					<i class="fa custom-caret"></i>
				</a>

				<div class="dropdown-menu">
					<ul class="list-unstyled">
						<li class="divider"></li>
						<!--<li><a role="menuitem" tabindex="-1" href="<?php echo base_url();?>admin/add_profile"><i class="fa fa-user"></i> My Profile</a></li>-->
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
				<div class="sidebar-title">Matrimony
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
								<a href="<?php echo base_url();?>dashboard">
									<i class="fa fa-home" aria-hidden="true"></i>
									<span>Dashboard</span>
								</a>
							</li>
							<!--<li  id="add_member" class="">-->
							<!--	<a href="<?php echo base_url();?>members_list/add_member">-->
							<!--		<i class="fa fa-home" aria-hidden="true"></i>-->
							<!--		<span>Add Member</span>-->
							<!--	</a>-->
							<!--</li>-->
							<!-- start of CRM Menu -->
							<li id="profiles" class="nav-parent">
								<a>
									<i class="fa fa-users" aria-hidden="true"></i>
									<span>Profiles</span>
								</a>
								<ul class="nav nav-children">
								    <li  id="members_detail" class="approved">
										<a href="<?php echo base_url();?>members_list">
											<span>Members Detail</span>
										</a>
									</li>
									<li  id="premium_members" class="pending">
										<a href="<?php echo base_url();?>members_list/premium">
											<span>Premium Members</span>
										</a>
									</li>
									<li  id="free_members" class="approved">
										<a href="<?php echo base_url();?>members_list/free">
											<span>Free Members</span>
										</a>
									</li>
									<li  id="deleted_members" class="approved">
										<a href="<?php echo base_url();?>members_list/delete_list">
											<span>Deleted Members</span>
										</a>
									</li>
								</ul>
							</li>
							
							<li id="profiles" class="nav-parent">
								<a>
									<i class="fa fa-users" aria-hidden="true"></i>
									<span>Search</span>
								</a>
								<ul class="nav nav-children">
								    <li  id="basic_search" class="approved">
										<a href="<?php echo base_url();?>basic_search">
											<span>Basic Search</span>
										</a>
									</li>
									<li  id="advance_search" class="approved">
										<a href="">
											<span>Advance Search</span>
										</a>
									</li>
								</ul>
							</li>
							
							
							<!-- End of CRM Menu -->
							
							 <li  id="pending_members" class="">
								<a href="<?php echo base_url();?>members_list/pending_member">
									<i class="fa fa-money" aria-hidden="true"></i>
									<span>Member Approval</span>
								</a>
							</li>
							
							<!--<li  id="plans" class="">-->
							<!--	<a href="<?php echo base_url();?>profile_image">-->
							<!--		<i class="fa fa-money" aria-hidden="true"></i>-->
							<!--		<span>Profile Image Approval</span>-->
							<!--	</a>-->
							<!--</li>-->
							
       <!--                     <li  id="plans" class="">-->
							<!--	<a href="<?php echo base_url();?>photolist">-->
							<!--		<i class="fa fa-money" aria-hidden="true"></i>-->
							<!--		<span>Image Approval</span>-->
							<!--	</a>-->
							<!--</li>-->
							
							<!--<li  id="plans" class="">-->
							<!--	<a href="<?php echo base_url();?>horoscopelist">-->
							<!--		<i class="fa fa-money" aria-hidden="true"></i>-->
							<!--		<span>Horoscope Approval</span>-->
							<!--	</a>-->
							<!--</li>-->
							<li  id="plans" class="">
								<a href="<?php echo base_url();?>plans">
									<i class="fa fa-money" aria-hidden="true"></i>
									<span>Premium Plans</span>
								</a>
							</li>

							<li  id="Payment_list" class="">
								<a href="<?php echo base_url();?>payment_list">
									<i class="fa fa-money" aria-hidden="true"></i>
									<span>Payment List</span>
								</a>
							</li>

							<li id="Expired_list">
								<a href="<?php echo base_url();?>expired_list">
									<i class="fa fa-exclamation" aria-hidden="true"></i>
									<span>Expired List</span>
								</a>	
							</li>
							
							<!-- End of CRM Menu -->
							<li id="config" class="nav-parent">
								<a href="javascript:;">
									<i class="fa fa-wrench" aria-hidden="true"></i>
									<span>Configuration</span>
								</a>
								<ul class="nav nav-children">    
									<li id="" class="payment">
										<a href="<?php echo base_url();?>payment">
											<span>Payments Setup</span>
										</a>
									</li>
									<li class="email">
										<a href="<?php echo base_url();?>email_setup">
											<span>Email Setup</span>
										</a>
									</li>	
								</ul>
							</li>

							<li  id="master" class="nav-parent">
								<a href="javascript:;">
									<i class="	fa fa-address-card-o" aria-hidden="true"></i>
									<span>Master</span>
								</a>
								<ul class="nav nav-children">    
									<li id="" class="religion">
										<a href="<?php echo base_url();?>add_religion">
											<span>Religion</span>
										</a>
									</li>
									<li class="caste">
										<a href="<?php echo base_url();?>add_caste">
											<span>Caste</span>
										</a>
									</li>	
									<li class="subcaste">
										<a href="<?php echo base_url();?>add_subcaste">
											<span>Sub Caste</span>
										</a>
									</li>
									<li class="housename">
										<a href="<?php echo base_url();?>add_housename">
											<span>House Name</span>
										</a>
									</li>
									<li class="gotharam">
										<a href="<?php echo base_url();?>add_gotharam">
											<span>Gotharam</span>
										</a>
									</li>
									<li class="language">
										<a href="<?php echo base_url();?>add_language">
											<span>Language</span>
										</a>
									</li>
									<li class="familyvalue">
										<a href="<?php echo base_url();?>add_familyvalue">
											<span>Family Value</span>
										</a>
									</li>
									<li class="familyvalue">
										<a href="<?php echo base_url();?>add_dosham">
											<span>Dosham</span>
										</a>
									</li>
									<li class="familystatus">
										<a href="<?php echo base_url();?>add_familystatus">
											<span>Family Status</span>
										</a>
									</li>
									<li class="onbehalf">
										<a href="<?php echo base_url();?>add_onbehalf">
											<span>Profile By</span>
										</a>
									</li>	
									<li class="raasi">
										<a href="<?php echo base_url();?>add_raasi">
											<span>Rashi</span>
										</a>
									</li>
									<li class="star">
										<a href="<?php echo base_url();?>add_star">
											<span>Star</span>
										</a>
									</li>
									<li class="familyvalue">
										<a href="<?php echo base_url();?>add_education">
											<span>Education</span>
										</a>
									</li>
									<li class="familyvalue">
										<a href="<?php echo base_url();?>add_occupation">
											<span>Occupation</span>
										</a>
									</li>
									<li class="familyvalue">
										<a href="<?php echo base_url();?>add_currency">
											<span>Currency</span>
										</a>
									</li>
									<li class="familyvalue">
										<a href="<?php echo base_url();?>add_currency_value">
											<span>Income</span>
										</a>
									</li>
								</ul>
							</li>
							<li id="Expired_list">
								<a href="<?php echo base_url();?>settings">
									<i class="fa fa-gear" aria-hidden="true"></i>
									<span>Profile Expired Status</span>
								</a>	
							</li>
							<li id="" class="changepass">
							    <a href="<?php echo base_url();?>login/passwordUpdate">
									<i class="fa fa-sign-out" aria-hidden="true"></i>
									<span>Change Profile</span>
								</a>
								<a href="<?php echo base_url();?>login/logout">
									<i class="fa fa-sign-out" aria-hidden="true"></i>
									<span>Logout</span>
								</a>
									
							</li>
						</ul>						
					</nav>
				</div>
			</div>
		</aside>
		<!-- end: sidebar -->



		<!-- Vendor -->
		<script src="<?php echo base_url();?>assets/vendor/jquery/jquery.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap/js/bootstrap.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/nanoscroller/nanoscroller.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/magnific-popup/magnific-popup.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>
		
		
		<!-- Head Libs -->
		<script src="<?php echo base_url();?>assets/vendor/modernizr/modernizr.js"></script>
		<!--  fancy box -->
		<script type="text/javascript" src="<?php echo base_url() ?>assets/fancybox/jquery-fancybox.js"></script>
		

		<!-- Specific Page Vendor -->

		<script src="<?php echo base_url();?>assets/vendor/bootstrap-multiselect/bootstrap-multiselect.js"></script>
		<!--<script src="<?php echo base_url();?>assets/vendor/select2/select2.js"></script>-->
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables/media/js/jquery.dataTables.js"></script>
		<script src="<?php echo base_url();?>assets/vendor/jquery-datatables/extras/TableTools/js/dataTables.tableTools.min.js"></script>
		<!--<script src="<?php echo base_url();?>assets/vendor/jquery-datatables-bs3/assets/js/datatables.js"></script>-->

		<!-- Theme Base, Components and Settings -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.js"></script>

		<!-- Theme Custom -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.custom.js"></script>

		<!-- Theme Initialization Files -->
		<script src="<?php echo base_url();?>assets/javascripts/theme.init.js"></script>


		<!-- Examples -->
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.default.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.row.with.details.js"></script>
		<script src="<?php echo base_url();?>assets/javascripts/tables/examples.datatables.tabletools.js"></script>

		<script src="<?php echo base_url();?>assets/javascripts/ui-elements/examples.modals.js"></script>

		<script type="text/javascript">
			setTimeout(function(){
				window.location.reload(1);
			}, 1800000);
		</script>

