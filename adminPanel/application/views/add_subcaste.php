 <?php

       /* $profilesgetdata=$this->db->get('admin')->result_array();
        foreach ($profilesgetdata as $key => $profilesgetdatas) {
            $companyname=$profilesgetdatas['companyname'];
            $companylogo=$profilesgetdatas['companylogo'];
        }*/

    ?> 
<!doctype html>
<html class="fixed">
	<head>
		
	</head>
	<body>
		<section class="body">

		
			<?php $this->load->view('includes/header');?>

				<section role="main" class="content-body">
					<header class="page-header">
						<h2>Sub Caste</h2>
					</header>

					<!-- start: page -->
					
						
			
						
						<section class="panel">
							<header class="panel-heading">
								<div class="panel-actions">
									<a href="#" class="panel-action panel-action-toggle" data-panel-toggle></a>
									<a href="#" class="panel-action panel-action-dismiss" data-panel-dismiss></a>
								</div>
						
								<button type="button" onclick="add_person()" class="mb-xs mt-xs mr-xs btn btn-primary"><i class="fa fa-plus"></i>  Add Sub Caste</button>

								<button type="button" onclick="reload_table()" class="mb-xs mt-xs mr-xs btn btn-default"><i class="fa fa-refresh"></i> Refresh</button>
							</header>
							<div class="panel-body table-responsive">
							<table class="table table-bordered table-striped mb-none" id="table">
									<thead>
										<tr>
											<th>S.No</th>
                                            <th>religion</th>
                                            <th>Caste</th>
											<th>Sub Caste</th>
											<th>Edit</th>
											<th>Delete</th>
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
		$( "#master" ).addClass( "nav-expanded" );
        $('.subcaste').addClass("nav-active");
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
            "url": "<?php echo site_url('add_subcaste/ajax_list')?>",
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

   

    //datepicker
    $('.datepicker').datepicker({
        autoclose: true,
        format: "yyyy-mm-dd",
        todayHighlight: true,
        orientation: "top auto",
        todayBtn: true,
        todayHighlight: true,  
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



function add_person()
{
    save_method = 'add';
    $('#form')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error'); // clear error class
    $('.help-block').empty(); // clear error string
    $('#modal_form').modal('show'); // show bootstrap modal
    $('.modal-title').text('Add Sub Caste'); // Set Title to Bootstrap modal title


   
}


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
function edit_person(id)
{
    save_method = 'update';
    $('#form')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error'); // clear error class
    $('.help-block').empty(); // clear error string

    //Ajax Load data from ajax
    $.ajax({
        url : "<?php echo site_url('add_subcaste/ajax_edit/')?>/" + id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        {

            $('[name="id"]').val(data.id);
            $('[name="religion"]').val(data.religion);
             $('[name="caste"]').val(data.caste);
             $('[name="subcaste"]').val(data.subcaste);
            $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit Sub Caste'); // Set title to Bootstrap modal title

        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from ajax');
        }
    });
}

function reload_table()
{
    table.ajax.reload(null,false); //reload datatable ajax 
}



function delete_person(id)
{
    if(confirm('Are you sure delete this data?'))
    {
        // ajax delete data to database
        $.ajax({
            url : "<?php echo site_url('add_subcaste/ajax_delete')?>/"+id,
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

</script>
<script type="text/javascript">
    $(document).ready(function (e){
        $("#form").on('submit',(function(e){
            e.preventDefault(); 
             var subcaste=$('#subcaste').val();    
             $.post('<?php echo base_url();?>add_subcaste/checksubcaste',{'subcaste':subcaste},function (data){            
			if(data)
		    {
             $('.valid').html('<div style="color:red;"><i class="fa fa-times-circle-o"></i> Already exists</div>');
             $('#caste').val('');
            }
            else
            { 
				if(save_method=='update')
				{
				  var urls='<?php echo base_url();?>add_subcaste/ajax_update';

				}
				else
				{
				  var urls='<?php echo base_url();?>add_subcaste/ajax_add';
				}
				$.ajax({
					url : urls,
					type: "POST",
					data: $('#form').serialize(),					
					success: function(data){
					  $('#btnsave').text('save');
					  $('#btnsave').attr('disabled',false);
					   var obj=jQuery.parseJSON(data);
						if(obj.status=='true')
						{                        
						  $.toast({heading: 'Success',text: obj.status,position: 'top-right',loaderBg:'#ff6849',icon: 'success',hideAfter: 3000,stack: 1 });
						  $('#modal_form').modal('hide');
						  $('#form')[0].reset();                      
						  table.ajax.reload(null,false);						  
						}
						else if(obj.status=='false')
						{
						  $.toast({heading: 'Oops',text: obj.status,position: 'top-right',loaderBg:'#ff6849',icon: 'error',hideAfter: 3000,stack: 1 });                                       
						}
						else
						{
							window.location.reload();
						}
					},
					error:function(){
					 //window.location.href='<?php echo base_url();?>dashboard';
					}
				});
            }
            });			
        }));
    });
</script>
<!-- Bootstrap modal -->
<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Person Form</h3>
            </div>
            <form  method="post" id="form" class="form-horizontal">
            <div class="modal-body form">
                    <input type="hidden" value="" name="id"/> 
                    <div class="form-body">

                      <?php 
                        $religion=$this->db->where('status',1)->get('religion')->result_array();                        
                        ?>
                  
                     <div class="form-group">
                            <label class="control-label col-md-3">Religion</label>
                            <div class="col-md-9">
                                
                                <span class="help-block"></span>
                                 <select name="religion" placeholder=""  class="form-control populate"   id="religion">
                                <option value="">Select Religion</option>
                                <?php 
                                foreach ($religion as $row) 
                                {
                                ?>
                                     <option value="<?php echo $row['religion'];?>"><?php echo $row['religion'];?></option>
                             <?php
                                    
                                }
                                ?>
                               
                               
                                </select>
                            </div>
                        </div>

                        
                        <div class="form-group subcat">
                            <label class="control-label col-md-3">Caste</label>
                            <div class="col-md-9">
                                
                                <span class="help-block"></span>
                                 <select name="caste" placeholder=""  class="form-control populate"   id="caste">
                                <option value="">Select Religion First</option>
                                <!-- <?php 
                                foreach ($caste as $row) 
                                {
                                ?>
                                     <option value="<?php echo $row['caste'];?>"><?php echo $row['caste'];?></option>
                             <?php
                                    
                                }
                                ?> -->                                                  
                                </select>
                            </div>
                        </div>

                       
                         <div class="form-group">
                            <label class="control-label col-md-3">Sub Caste</label>
                            <div class="col-md-9">
                                <input name="subcaste" id="subcaste"   placeholder="subcaste" class="form-control" type="text">
                                <span class="help-block"></span>
                                <div class="valid"></div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
             </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->



	</body>
</html>
<script type="text/javascript">
    $(document).ready(function(){
        $("#religion").change(function(){
            var religion=$('#religion').val();
            $.post('<?php echo base_url();?>add_subcaste/selectcaste',{'religion':religion},function(data){

                $('.subcat').html(data);

            });

        });
        });
</script>