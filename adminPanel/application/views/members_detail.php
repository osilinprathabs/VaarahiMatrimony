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
						<h2>Members Detail</h2>
					</header>
					<?php $msg = $this->session->flashdata('msg'); if((isset($msg)) && (!empty($msg))) { ?>
<div class="alert btn-primary alert-micro btn-rounded pastel light dark" >
<a href="#" class="close" data-dismiss="alert">&times;</a>
<?php print_r($msg); ?>
</div>
<?php } ?>

<?php $msg = $this->session->flashdata('msg1'); if((isset($msg)) && (!empty($msg))) { ?>
<div class="alert alert-micro btn-rounded alert-danger">
<a href="#" class="close" data-dismiss="alert">&times;</a>
<?php print_r($msg); ?>
</div>
<?php } ?>
					<!-- start: page -->
						<section class="panel">
							<div class="panel-body table-responsive">
	<form name="from" id="form-filter" method="post" >
<table >
<tr>
<td>
<div class="col-sm-12">
<select class="form-control" id="gender" name="gender">
    <option value="">Select Gender</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
</select>
</div>
</td>

<td>
<div class="col-sm-12">
<select class="form-control" id="dosham" name="dosham">
    <option value="">Select Dhosam</option>
    <?php $dosham = $this->db->get('dosham')->result_array();
    foreach($dosham as $r) {
    ?>
    <option value="<?php echo $r['id'];?>"><?php echo $r['dosham'];?></option>
    <?php } ?>
</select>
</div>
</td>
<td>
<div class="col-sm-12">
<select class="form-control" id="subcaste" name="subcaste">
    <option value="">Subcaste</option>
    <?php $subcaste = $this->db->order_by('subcaste')->get('subcaste')->result_array();
    foreach($subcaste as $r) {
    ?>
    <option value="<?php echo $r['id'];?>"><?php echo $r['subcaste'];?></option>
    <?php } ?>
    
</select>
</div>
</td>
<td>
<div class="col-sm-12">
<input type="text" class="from-control datepicker" id="from_date" name="from_date" value="" placeholder="From Date" >    
</div>
</td>
<td>
<div class="col-sm-12">
<input type="text" class="from-control datepicker" id="to_date" name="from_date" value="" placeholder="To Date">    
</div>
</td>
<td>&nbsp;</td>       
<td>
</td>
<td>&nbsp;&nbsp;&nbsp;</td>
<td>

<button type="button" id="btn-filter" class="btn btn-primary">Filter</button>
<button type="button" id="btn-reset" class="btn btn-default">Reset</button>

</td>
</tr>
</table>
</form>
							    
							<table class="table table-bordered table-striped mb-none" id="table">
									<thead>
										<tr>
											<th>S.No</th>  
											<th>Date</th>
                                            <th>MID No</th>
                                            <th>Gender</th>
                                            <th>Name</th>
                                            <th>Mobile No</th> 
                                             <th>Password</th>   
                                             <th>Otp</th>
											<th>Verification</th>
											<th>Status</th>
											<th>View</th>
											<th>Manage</th>
										</tr>
									</thead>
									<tbody>
																	
										
									</tbody>
								</table>
							</div>
							
							<div align="center"><a href="<?php echo base_url();?>members_list/excel_download"><button class="btn btn-info">Excel Download</button></a></div>
						</section>
					<!-- end: page -->
				</section>
			</div>
		</section>
<!---MID----MODAL------->

<div class="modal fade" id="mid_modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title"></h3>
            </div>
            <form  method="post" id="form_mid" action="<?php echo base_url()?>members_list/updatemid" class="form-horizontal">
            <div class="modal-body ">
                    <input type="hidden" value="" id="mmid" name="mmid"/> 
                    <div class="form-body">
                     <div class="form-group">
                            <label class="control-label col-md-3">Enter MID No</label>
                            <div class="col-md-9">
                                
                                <span class="help-block"></span>
                                 <input type="text" name="mid" placeholder="Enter MID No"  required class="form-control populate"   id="mid">
                                
                            </div>
                        </div>

                        </div>
                    </div>
            
            <div class="modal-footer">
                <button type="submit" id="submits" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
             </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->


<!--------------->
		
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
    	
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.
        "pageLength": 50,
        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo site_url('members_list/member_list')?>",
            "type": "POST",
            "data": function ( data ) {
            data.gender = $('#gender').val();
            data.subcaste = $('#subcaste').val();
            data.dosham = $('#dosham').val();
            data.from_date = $('#from_date').val();
            data.to_date = $('#to_date').val();
            


}
        },

        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ -1 ], //last column
            "orderable": false, //set not orderable
        },
        ],

    });
    
    $('#btn-filter').click(function(){ //button filter event click
table.ajax.reload(null,false);  //just reload table
});
$('#btn-reset').click(function(){ //button reset event click
$('#form-filter')[0].reset();
table.ajax.reload(null,false);  //just reload table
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
function edit_person(id)
{
    save_method = 'update';
    $('#form')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error'); // clear error class
    $('.help-block').empty(); // clear error string

    //Ajax Load data from ajax
    $.ajax({
        url : "<?php echo site_url('members_list/ajax_edit/')?>/" + id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        {

            $('[name="id"]').val(data.id);
            $('[name="religion"]').val(data.religion);
             $('[name="caste"]').val(data.caste);
            $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit Caste'); // Set title to Bootstrap modal title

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
            url : "<?php echo site_url('members_list/ajax_delete')?>/"+id,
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

function addmid(id){
    
    $("#mmid").val(id);
    $('#mid_modal').modal('show');
}
function approve(id)
{
    if(confirm('Are you sure Aprrove this data?'))
    {
        // ajax delete data to database
        $.ajax({
            url : "<?php echo site_url('members_list/approve_person')?>/"+id,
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
                alert('Error Approve data');
            }
        });
    }
}

function suspend(id)
{
    if(confirm('Are you sure Suspend this data?'))
    {
        // ajax delete data to database
        $.ajax({
            url : "<?php echo site_url('members_list/suspend_person')?>/"+id,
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
                alert('Error Suspend data');
            }
        });
    }
}




</script>
<script type="text/javascript">
    $(document).ready(function (e){
        $("#form").on('submit',(function(e){
            e.preventDefault(); 
   //           var caste=$('#caste').val();    
   //           $.post('<?php echo base_url();?>admin/add_caste/checkcaste',{'caste':caste},function (data){            
			// if(data)
		 //    {
   //           $('.valid').html('<div style="color:red;"><i class="fa fa-times-circle-o"></i> Already exists</div>');
   //           $('#caste').val('');
   //          }
   //          else
   //          { 
				if(save_method=='update')
				{
				  var urls='<?php echo base_url();?>members_list/ajax_update';

				}
				// else
				// {
				//   var urls='<?php echo base_url();?>admin/add_caste/ajax_add';
				// }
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

                       
                         <div class="form-group">
                            <label class="control-label col-md-3">Caste</label>
                            <div class="col-md-9">
                                <input name="caste" id="caste"   placeholder="caste" class="form-control" type="text">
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