<?php error_reporting(0); ?>
<!doctype html>
<html class="fixed">
<head></head>
<body>
	<section class="body">
		<?php $this->load->view('includes/header');?>
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>Plans</h2>
			</header>
			<div class="col-md-12" style="padding:2%">
				<a href="<?php echo base_url();?>plans/package" class="mb-xs mt-xs mr-xs btn btn-primary"><i class="fa fa-plus"></i>  Add Package</a>
				<br >
			</div>
			<?php  $plan=$this->db->order_by('amount')->get('plans')->result();
			foreach ($plan as $k) {
				for($i=0;$i<count($k->name);$i++){
					?>
					<div class="col-sm-4 col-lg-3">
						<div class="panel" >
							<div class="panel-body" <?php if ($k->name=='Free'){?> style="background-color: #8f9ea6;"<?php } ?>>
								<div class="text-right">
								<?php if ($k->name!='Free') { ?>
									<a  class="btn btn-danger btn-xs add-tooltip" style="border-radius: 50%;" href="<?php echo base_url();?>plans/ajax_delete/<?php echo $k->id; ?>" title="Delete" onclick="return confirm('Are You Sure Want to Delete?')"><i class="fa fa-close"></i></a><?php } ?>
									<?php if ($k->name=='Free'){?> <br> <?php } ?>
								</div>
								<div class="text-center" style="margin-top: 22px;">
									<img src="<?php echo base_url();?>uploads/<?php echo $k->image ?>" height="100" alt="Image">
									<h3 ><?php echo $k->name ?></h3>
									<p style="font-size: 25px"><b>Amount:<?php echo $k->amount ?></b></p>
									<p>Contact Credits: <?php echo $k->mobileno ?> </p>
									<p>Validity (Days): <?php echo $k->validity ?> </p>
									<p>Premium List: <?php echo $k->premium_list ?></p>
									<p>Express Interest: <?php echo $k->interest ?></p>
									<p>Star Matching: <?php echo $k->star_matching ?></p>
									<p>Receive Interest: <?php echo $k->receive_interest ?></p>
									
								</div>
								<div class="col-sm-12">
									<a href="<?php echo base_url();?>plans/ajax_edit/<?php echo $k->id; ?>"  class="btn btn-mint btn-primary " style="width: 100%" ><i class="fa fa-edit"></i> Edit</a>
								</div>
							</div>
						</div>							
					</div>
					<?php }} ?>
				</section>
			</section>
		</body>
		</html>
		<script type="text/javascript">
			$(document).ready(function(){
				$( "#plans" ).addClass( "nav-expanded" );
				$('.plans').addClass("nav-active");
			});
		</script>
