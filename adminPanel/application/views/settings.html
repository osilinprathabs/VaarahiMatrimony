<!DOCTYPE html>
<html class="fixed">
<head>

</head>
<body>
  <section class="body">
     <?php $this->load->view('includes/header');?>
     <section role="main" class="content-body">
       <header class="page-header">
          <h2>Expired List</h2>
      </header>
      <section class="panel">
<!--          <header class="panel-heading">
            <div class="panel-actions">
               <a href="#" class="panel-action panel-action-toggle" data-panel-toggle></a>
               <a href="#" class="panel-action panel-action-dismiss" data-panel-dismiss></a>
           </div>
           <button type="button" onclick="add_person()" class="mb-xs mt-xs mr-xs btn btn-primary"><i class="fa fa-plus"></i>  Add User</button>

           <button type="button" onclick="reload_table()" class="mb-xs mt-xs mr-xs btn btn-default"><i class="fa fa-refresh"></i> Refresh</button>
       </header> -->
       <div class="panel-body table-responsive">
                 <form method="post" id="form-filter" action="<?php echo base_url();?>order/search">
            <table>
              <td style="width: 88px;">
                From Date
              </td>
              <td>
                <input type="text" class="form-control  datepicker-autoclose" name="fromdate" id="sfromdate" style="font-size:16px;width:143px;" value="<?php /*echo date('d-m-Y'); */ ?>">
              </td>
              <td>&nbsp;&nbsp;&nbsp;&nbsp;
                To Date &nbsp;&nbsp;
              </td>
              <td>    
                <input type="text" class="form-control datepicker-autoclose" name="todate" id="stodate" style="font-size:16px;width:143px;" value="<?php /* echo date('d-m-Y'); */ ?>">
              </td>
              <td>
                <button type="button" id="btn-filter" class="btn btn-primary" style="margin-left:20px;">Filter</button>
                <button type="button" id="btn-reset" class="btn btn-info">Reset</button>
              </td>
            </table>
            <br>
          </form>
         <table class="table table-bordered table-striped mb-none" id="table">
           <thead>
              <tr>
                 <th>S.No</th>
                 <th>Member Id</th>
                 <th>Date Of Joining</th>
                 <th>Name</th>
                 <th>Package</th>
                 <th>Expired On</th>
                 <th>Upgrade</th>
                 <!-- <th>Password</th> -->
                 <!-- <th>Edit</th> -->
                 <!-- <th>Delete</th> -->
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


<div class="modal" id="upgrade_modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Upgrade Pack</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <form method="post" action="<?php echo base_url();?>expired_list/upgrade_plan">
      <div class="modal-body">
        
            <div class="col-md-12">
                <label>Package</label>
                    <select class="form-control" id="plan" name="plan" required>
                        <option value="">Select</option>
                        <?php
                        $plans = $this->db->where('amount >',0)->get('plans')->result_array();
                        foreach($plans as $r) {
                        ?>
                        <option vlaue="<?php echo $r['name'];?>"><?php echo $r['name'];?></option>
                        <? } ?>
                    </select>
            </div>
            
            <!--<div class="col-md-12">-->
            <!--    <label>Month</label>-->
            <!--        <select class="form-control" id="plan_month" name="plan_month" required>-->
            <!--            <option value="">Select</option>-->
            <!--            <option value="three_month">Three Month</option>-->
            <!--            <option value="six_month">Six Month</option>-->
            <!--            <option value="one_year">One Year</option>-->
            <!--        </select>-->
            <!--</div>-->
            
            <div class="col-md-12">
                <label>Payment Type</label>
                    <select class="form-control" id="payment_type" name="payment_type" required>
                        <option value="">Select</option>
                        <option value="Cash">Cash</option>
                        <option value="Online">Online</option>
                    </select>
            </div>
            
            <div class="col-md-12">
                <label>Date</label>
                    <input type="text" class="form-control datepicker-autoclose" id="start_date" name="start_date" value="<?php echo date('d-m-Y');?>" required>
                    <input class="form-control" type="hidden" name="mem_id" id="mem_id">
            </div>
            
            <div class="clearfix"></div>
            <br>
        
      </div>
      
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
      
      </form>
      
      
    </div>
  </div>
</div>


<script type="text/javascript">
  $(document).ready(function(){
    $( "#Expired_list" ).addClass( "nav-expanded" );
        $('#Expired_list').addClass("nav-active");
    });
    
function upgrade(id)
{
    $('#mem_id').val(id);
    $('#upgrade_modal').modal('show');
}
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
            "url": "<?php echo site_url('expired_list/ajax_list')?>",
            "type": "POST",
            "data": function ( data ) {
            data.fromdate = $('#sfromdate').val();
            data.todate = $('#stodate').val();
          },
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
            $("#pfromdate").val($("#sfromdate").val());
            $("#ptodate").val($("#stodate").val());
              table.ajax.reload(null,false);  //just reload table
            });
          $('#btn-reset').click(function(){ //button reset event click
            $('#form-filter')[0].reset();
            $("#pfromdate").val('');
            $("#ptodate").val('');
              table.ajax.reload(null,false);  //just reload table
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

jQuery('.datepicker-autoclose').datepicker({ autoclose: true,todayHighlight: true });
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
    $('.modal-title').text('Add User'); // Set Title to Bootstrap modal title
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
            url : "<?php echo site_url('expired_list/ajax_delete')?>/"+id,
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
            var name=$('#name').val();
            $.post('<?php echo base_url();?>expired_list/checkuser',{'name':name},function (data){
             if(data)
             {
               $('.valid').html('<div style="color:red;"><i class="fa fa-times-circle-o"></i> Already exists</div>');
               $('#user').val('');
           }
           else
           { 
            if(save_method=='update')
            {
              var urls='<?php echo base_url();?>expired_list/ajax_update';
          }
          else
          {
              var urls='<?php echo base_url();?>expired_list/ajax_add';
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

</body>
</html>