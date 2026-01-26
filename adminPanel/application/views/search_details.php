<!doctype html>
<html class="fixed">
	<head>
	</head>
	<body>
		<section class="body">		
			<?php $this->load->view('includes/header');?>

				<section role="main" class="content-body">
					<header class="page-header">
						<h2>Members Detail</h2>
					</header>
					<!-- start: page -->
						<section class="panel">
							<div class="panel-body table-responsive">
	
							    
							<table class="table table-bordered table-striped mb-none" id="table">
									<thead>
										<tr>
											<th>S.No</th>  
											<th>Date</th>
                                            <th>Member Id</th>
                                            <th>Gender</th>
                                            <th>Name</th>
                                            <th>Mobile No</th>      
											<th>Verification</th>
											<th>Status</th>
											<th>View</th>
										</tr>
									</thead>
									<tbody>
									<?php
								//	print_r($result); exit;
									$i=0;
									foreach($result as $r) {
									    $code=base64_encode($r['id']);
									   $verify_status1 = $r['verify_status'];
			                            $status1 = $r['status'];
                            			if($verify_status1==0){
                            				$verify_status = '<p style="color:red;">Pending</p>';
                            			}else{
                            				$verify_status = '<p style="color:green;">Verified</p>';
                            			}
                            			if($status1==1){
                            				$status = '<p style="color:green;">Active</p>';
                            			}else if($status1==2){
                            				$status = '<p style="color:red;">Suspend</p>';
                            			}
                            			else if($status==3){
                            				$status = '<p style="color:yellow;">Reject</p>';
                            			}
                            			else {
                            				$status = '<p style="color:Blue;">Deleted</p>';
                            			}
									?>
									<tr>
									    <td><?php echo $i;?></td>
									    <td><?php echo $r['date'];?></td>
									    <td><?php echo $r['userid'];?></td>
									    <td><?php echo $r['gender'];?></td>
									    <td><?php echo $r['name'];?></td>
									    <td><?php echo $r['mobileno'];?></td>
									    <td><?php echo $verify_status;?></td>
									    <td><?php echo $status;?></td>
									    <td><a class="btn btn-primary btn-custom waves-effect waves-light" href="<?php echo base_url();?>members_list/profile/<?php echo $code;?>"  >View</a></td>
									</tr>
									<?php $i++; } ?>
									</tbody>
								</table>
							</div>
							
						
						</section>
					<!-- end: page -->
				</section>
			</div>
		</section>

		
<script type="text/javascript">
	$(document).ready(function(){
		$( "#profiles" ).addClass( "nav-expanded" );
        $('#members_detail').addClass("nav-active");
        
$('.datepicker').datepicker({
    format: 'mm/dd/yyyy',
    todayHighlight	: true
});


	});
</script>

<script type="text/javascript">

var save_method; //for save method string
var table;

$(document).ready(function() {

    //datatables
    table = $('#table').DataTable({ 
    	 "pageLength": 50,
    });
    
    


    //set input/textarea/select event when change value, remove class error and remove text help block 
    $("input").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
    $("textarea").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
    $("select").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });

});

function lettersOnly(evt) {
       evt = (evt) ? evt : event;
       var charCode = (evt.charCode) ? evt.charCode : ((evt.keyCode) ? evt.keyCode :
          ((evt.which) ? evt.which : 0));
       if (charCode > 31 && (charCode < 65 || charCode > 90) &&
          (charCode < 97 || charCode > 122)) {
          //alert("Enter letters only.");
          return false;
       }
       return true;
     }


function reload_table()
{
    table.ajax.reload(null,false); //reload datatable ajax 
}



</script>

	</body>
</html>