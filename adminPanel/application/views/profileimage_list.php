<!doctype html>
<html class="fixed">
	<head>
	</head>
	<body>
		<section class="body">		
			<?php $this->load->view('includes/header');?>

				<section role="main" class="content-body">
					<header class="page-header">
						<h2>Photo List</h2>
					</header>
					<!-- start: page -->
						<section class="panel">
							
							<div class="panel-body table-responsive">
							<table class="table table-bordered table-striped mb-none" id="table">
									<thead>
										<tr>
											<th>S.No</th>                                            
                                            <th>Member Id</th>
                                            <th>File Name</th> 
											<th>Status</th>
											<th>View</th>
											<th>Manage</th>
										</tr>
									</thead>
									<tbody>
																	
										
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
		//$( "#profiles" ).addClass( "nav-expanded" );
        $('#dashboard').addClass("nav-active");
	});
</script>

<script type="text/javascript">

var save_method; //for save method string
var table;

$(document).ready(function() {

    //datatables
    table = $('#table').DataTable({ 
    	
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.
        "pageLength": 50,
        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo site_url('profile_image/photo_list')?>",
            "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ -1 ], //last column
            "orderable": false, //set not orderable
        },
        ],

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


function reload_table()
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

function delete_posts(id)
{
    if(confirm('Are you sure delete this data?'))
    {
        // ajax delete data to database
        $.ajax({
            url : "<?php echo site_url('profile_image/ajax_delete')?>/"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data)
            {
                //if success reload ajax table
                $('#modal_form').modal('hide');
                reload_table();
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                alert('Error deleting data');
            }
        });
    }
}
function approve_posts(id)
{
   if(confirm('Are you sure to approve this data?'))
    {
        // ajax delete data to database
        $.ajax({
            url : "<?php echo site_url('profile_image/approve_posts')?>/"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data)
            {
                //if success reload ajax table
                $('#modal_form').modal('hide');
                reload_table();
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                alert('Error Occured');
            }
        });
      }    
}
function reject_posts(id)
{
  if(confirm('Are you sure to reject this data?'))
    {
        // ajax delete data to database
        $.ajax({
            url : "<?php echo site_url('profile_image/reject_posts')?>/"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data)
            {
                //if success reload ajax table
                $('#modal_form').modal('hide');
                reload_table();
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                alert('Error Occured');
            }
        });
      }    
}
</script>
</body>
</html>