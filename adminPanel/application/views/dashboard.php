<!doctype html>
<html class="fixed">
<head>

</head>
<body>
	<section class="body">
		<?php $this->load->view('includes/header');?>
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>Dashboard</h2>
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
				<div class="col-md-12">
					<div class="row">
						<div class="col-md-4">
							<section class="panel panel-featured-left panel-featured-primary">
								<div class="panel-body">
									<div class="widget-summary widget-summary-md">
										<div class="widget-summary-col widget-summary-col-icon">
											<div class="summary-icon bg-primary">
												<i class="fa fa-users" aria-hidden="true"></i>
											</div>
										</div>
										<div class="widget-summary-col">
											<div class="summary">
												<h4 class="title">Total Profiles</h4>
												<div class="info">
													<strong class="amount"><?php echo $profile_count;?></strong>

												</div>
											</div>
											<div class="summary-footer">
												<a class="text-muted text-uppercase" href="<?php echo base_url();?>members_list">(View Details)</a>
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>
						
						<div class="col-md-4">
							<section class="panel panel-featured-left panel-featured-primary">
								<div class="panel-body">
									<div class="widget-summary widget-summary-md">
										<div class="widget-summary-col widget-summary-col-icon">
											<div class="summary-icon bg-primary">
												<i class="fa fa-users" aria-hidden="true"></i>
											</div>
										</div>
										<div class="widget-summary-col">
											<div class="summary">
												<h4 class="title">Total No of  Female</h4>
												<div class="info">
													<strong class="amount"><?php echo $female_count; ?></strong>															
												</div>
											</div>
											<div class="summary-footer">
											   <a href="<?php echo base_url();?>members_list/brides_list" class="text-muted text-uppercase">(View Details)</a>
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>
						<div class="col-md-4">
							<section class="panel panel-featured-left panel-featured-primary">
								<div class="panel-body">
									<div class="widget-summary widget-summary-md">
										<div class="widget-summary-col widget-summary-col-icon">
											<div class="summary-icon bg-primary">
												<i class="fa fa-users" aria-hidden="true"></i>
											</div>
										</div>
										<div class="widget-summary-col">
											<div class="summary">
												<h4 class="title">Total No of  Male</h4>
												<div class="info">
													<strong class="amount"><?php echo $male_count; ?></strong>															
												</div>
											</div>
											<div class="summary-footer">
											<a href="<?php echo base_url();?>members_list/grooms_list" class="text-muted text-uppercase">(View Details)</a>	
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>
						<div class="col-md-4">
							<section class="panel panel-featured-left panel-featured-primary">
								<div class="panel-body">
									<div class="widget-summary widget-summary-md">
										<div class="widget-summary-col widget-summary-col-icon">
											<div class="summary-icon bg-primary">
												<i class="fa fa-users" aria-hidden="true"></i>
											</div>
										</div>
										<div class="widget-summary-col">
											<div class="summary">
												<h4 class="title">Approval Pending</h4>
												<div class="info">
													<strong class="amount"><?php echo $pending_status;?></strong>
												</div>
											</div>
											<div class="summary-footer">
												<a class="text-muted text-uppercase" href="<?php echo base_url();?>members_list/pending_member">(View Details)</a>
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>	

						<!--<div class="col-md-4">-->
						<!--	<section class="panel panel-featured-left panel-featured-primary">-->
						<!--		<div class="panel-body">-->
						<!--			<div class="widget-summary widget-summary-md">-->
						<!--				<div class="widget-summary-col widget-summary-col-icon">-->
						<!--					<div class="summary-icon bg-primary">-->
						<!--						<i class="fa fa-users" aria-hidden="true"></i>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--				<div class="widget-summary-col">-->
						<!--					<div class="summary">-->
						<!--						<h4 class="title">Email Verification</h4>-->
						<!--						<div class="info">-->
						<!--							<strong class="amount"><?php echo $email_status;?></strong>-->

						<!--						</div>-->
						<!--					</div>	-->
						<!--					<div class="summary-footer">-->
						<!--						<a href="javascript:;" class="text-muted text-uppercase">(View Details)</a>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</section>-->
						<!--</div>-->
						
						
						<div class="col-md-4">
							<section class="panel panel-featured-left panel-featured-primary">
								<div class="panel-body">
									<div class="widget-summary widget-summary-md">
										<div class="widget-summary-col widget-summary-col-icon">
											<div class="summary-icon bg-primary">
												<i class="fa fa-users" aria-hidden="true"></i>
											</div>
										</div>
										<div class="widget-summary-col">
											<div class="summary">
												<h4 class="title">Paid Members</h4>
												<div class="info">
													<strong class="amount"><?php echo $premium_members; ?></strong>															
												</div>
											</div>
											<div class="summary-footer">
												<a href="<?php echo base_url(); ?>members_list/paid_member" class="text-muted text-uppercase">(View Details)</a>
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>
						
						
						
						<div class="col-md-4">
							<section class="panel panel-featured-left panel-featured-primary">
								<div class="panel-body">
									<div class="widget-summary widget-summary-md">
										<div class="widget-summary-col widget-summary-col-icon">
											<div class="summary-icon bg-primary">
												<i class="fa fa-users" aria-hidden="true"></i>
											</div>
										</div>
										<div class="widget-summary-col">
											<div class="summary">
												<h4 class="title">Profile Image Approval</h4>
												<div class="info">
													<strong class="amount"><?php echo $gallery;?></strong>															
												</div>
											</div>
											<div class="summary-footer">
												<a href="<?php echo base_url(); ?>profile_image" class="text-muted text-uppercase">(View Details)</a>
											</div>
										</div>
									</div>
								</div>
							</section>
						</div>
						
						<!--<div class="col-md-4">-->
						<!--	<section class="panel panel-featured-left panel-featured-primary">-->
						<!--		<div class="panel-body">-->
						<!--			<div class="widget-summary widget-summary-md">-->
						<!--				<div class="widget-summary-col widget-summary-col-icon">-->
						<!--					<div class="summary-icon bg-primary">-->
						<!--						<i class="fa fa-users" aria-hidden="true"></i>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--				<div class="widget-summary-col">-->
						<!--					<div class="summary">-->
						<!--						<h4 class="title">Gallery Approval Pending</h4>-->
						<!--						<div class="info">-->
						<!--							<strong class="amount"><?php echo $photos_count;?></strong>															-->
						<!--						</div>-->
						<!--					</div>-->
						<!--					<div class="summary-footer">-->
						<!--						<a href="<?php echo base_url(); ?>photolist" class="text-muted text-uppercase">(View Details)</a>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</section>-->
						<!--</div>-->
						
						<!--<div class="col-md-4">-->
						<!--	<section class="panel panel-featured-left panel-featured-primary">-->
						<!--		<div class="panel-body">-->
						<!--			<div class="widget-summary widget-summary-md">-->
						<!--				<div class="widget-summary-col widget-summary-col-icon">-->
						<!--					<div class="summary-icon bg-primary">-->
						<!--						<i class="fa fa-users" aria-hidden="true"></i>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--				<div class="widget-summary-col">-->
						<!--					<div class="summary">-->
						<!--						<h4 class="title">Horoscope Approval Pending</h4>-->
						<!--						<div class="info">-->
						<!--							<strong class="amount"><?php echo $horoscope_count;?></strong>															-->
						<!--						</div>-->
						<!--					</div>														-->
						<!--					<a href="<?php echo base_url(); ?>horoscopelist" class="text-muted text-uppercase">(View Details)</a>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</section>-->
						<!--</div>-->
								<!--<div class="col-md-4">
									<section class="panel panel-featured-left panel-featured-primary">
										<div class="panel-body">
											<div class="widget-summary widget-summary-md">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-primary">
														<i class="fa fa-users" aria-hidden="true"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">No of Users</h4>
														<div class="info">
															<strong class="amount"><?php echo $cancelledleadcount;?></strong>															
														</div>
													</div>
													<div class="summary-footer">
														<a href="javascript:;" class="text-muted text-uppercase">(View Details)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="clearfix"></div>
								<div class="col-md-4">
									<section class="panel panel-featured-left panel-featured-primary">
										<div class="panel-body">
											<div class="widget-summary widget-summary-md">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-primary">
														<i class="fa fa-users" aria-hidden="true"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">No of service</h4>
														<div class="info">
															<strong class="amount"><?php echo $cancelledleadcount;?></strong>															
														</div>
													</div>
													<div class="summary-footer">
														<a href="javascript:;" class="text-muted text-uppercase">(View Details)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>-->
								<div class="clearfix"></div>
							</div>
						</div>
					</section>
				</div>
			</div>
			<div class="row">
			</section>
		</div>
	</section>
</div>
</div><!-- end: page -->
</section>
</div>
</section>
<style>
	.anch{
		padding: 4px;
		font-size: 15px;
		border: 1px solid #434a62;
		border-radius: 3px; 
		background: #434a62 none repeat scroll 0% 0%; 
		color: white;
		font-weight: bold; 
		text-decoration: none;

	}
	.anch:hover,.anch:focus
	{
		padding: 4px;
		font-size: 15px;
		border: 1px solid #434a62;
		border-radius: 3px; 
		background: #434a62 none repeat scroll 0% 0%; 
		color: white;
		font-weight: bold; 
		text-decoration: none;
	}
</style>

<script type="text/javascript">
	$(document).ready(function(){
		$( "#dashboard" ).addClass( "nav-expanded" );
		$('.dashboard').addClass("nav-active");
		$('#myTabletoday').DataTable({
			"pageLength": 50
		});
		$('#myTableyesterday').DataTable({
			"pageLength": 50
		});
		$('#myTabletomorrow').DataTable({
			"pageLength": 50
		});
	});
</script>
</body>
</html>