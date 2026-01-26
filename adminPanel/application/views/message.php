<!DOCTYPE html>
<html class="fixed">
<head></head>
<body>
	<section class="body">		
		<?php $this->load->view('includes/header');?>
		<section role="main" class="content-body">
			<header class="page-header">
				<h2>Message</h2>
			</header>
			<!-- start: page -->
			<section class="panel">
				<header class="panel-heading">
					<h4><strong>Send Message</strong></h4>
				</header>
				<div class="panel-body ">
					<form  method="POST" id="form" class="form-horizontal" enctype='multipart/form-data' action="<?php echo base_url();?>add_message/insert">
						<div class="col-md-12">
							<div class="col-md-1"></div>
							<div class="col-md-8">
								<div class="form-group">
									<label class="control-label col-md-3">User ID</label>
									<div class="col-md-9">                               
										<input type="text" name="partnerid" id="partnerid" class="form-control" value="<?php echo $partnerid; ?>" readonly>
										<span class="help-block"></span>
										<div class="valid"></div>     
									</div>
								</div>
								
							
								<div class="form-group">
									<label class="control-label col-md-3">Message</label>
									<div class="col-md-9">
									    <textarea class="form-control" name="message" id="message" rows="3"></textarea>
										<span class="help-block"></span>
										<div class="valid"></div>
									</div>
								</div>
							
							</div>
							<div class="col-md-3"></div>
						</div>
						<br>
						<br>
						<div align="center">
							<button type="submit" id="btnSave" class="btn btn-primary">Send</button>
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
		$( "#members" ).addClass( "nav-expanded" );
		$('.members_list').addClass("nav-active");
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