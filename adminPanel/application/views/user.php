<?php echo $userid->id;
$uid='U0001';
if(!empty($userid)){
  $bond_no='U000'.$userid->id;
  $bondLen = strlen($bond_no)-1;
  $bondOnlyNum = filter_var($bond_no, FILTER_SANITIZE_NUMBER_INT);
  $bondOnlyNum++;
  $uid = 'U'.sprintf('%0'.$bondLen.'d', $bondOnlyNum); 
}
?>
<!DOCTYPE html>
<html class="fixed">
<head>

</head>
<body>
  <section class="body">
   <?php $this->load->view('includes/header');?>
   <section role="main" class="content-body">
     <header class="page-header">
      <h2>User</h2>
    </header>
    <section class="panel">
     <header class="panel-heading">
      <div class="panel-actions">
       <a href="#" class="panel-action panel-action-toggle" data-panel-toggle></a>
       <a href="#" class="panel-action panel-action-dismiss" data-panel-dismiss></a>
     </div>
     <a href="<?php echo base_url(); ?>create_user/adduser">
     <button type="button"  class="mb-xs mt-xs mr-xs btn btn-primary"><i class="fa fa-plus"></i>  Add User</button></a>

     <button type="button" onclick="reload_table()" class="mb-xs mt-xs mr-xs btn btn-default"><i class="fa fa-refresh"></i> Refresh</button>
   </header>
   <div class="panel-body table-responsive">
     <table class="table table-bordered table-striped mb-none" id="table">
       <thead>
        <tr>
         <th>S.No</th>
         <th>Name</th>
         <th>Designation</th>
         <th>Mobile No</th>
         <th>Email</th>
         <th>Date Of Joining</th>
         <th>Username</th>
         <th>Password</th>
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
    $('.create_user').addClass("nav-active");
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
          "url": "<?php echo site_url('create_user/ajax_list')?>",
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
    function edit_person(id)
    {
      save_method = 'update';
    $('#form')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error'); // clear error class
    $('.help-block').empty(); // clear error string
    //Ajax Load data from ajax
    $.ajax({
      url : "<?php echo site_url('create_user/ajax_edit/')?>/" + id,
      type: "GET",
      dataType: "JSON",
      success: function(data)
      {
        $('[name="id"]').val(data.id);
        $('[name="name"]').val(data.name);
        $('[name="designation"]').val(data.designation);
        $('[name="mobileno"]').val(data.mobileno);
        $('[name="email"]').val(data.email);
        $('[name="doj"]').val(data.doj);
        $('[name="username"]').val(data.username);
        $('[name="password"]').val(data.password);
        $('[name="sub_menu_link"]').val(data.sub_menu_link);
        $('[name="selectedMainMenu"]').val(data.selectedMainMenu);
        $('[name="selectedSubMenu"]').val(data.selectedSubMenu);
        // var sub = $('[id="sub_menu_link"]').val(data.sub_menu_link);
            $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit User'); // Set title to Bootstrap modal title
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
  function isNumber(evt)
{
var charCode = (evt.which) ? evt.which : event.keyCode
if (charCode > 31 && (charCode < 48 || charCode > 57))
return false;
return true;
}
  function delete_person(id)
  {
    if(confirm('Are you sure delete this data?'))
    {
        // ajax delete data to database
        $.ajax({
          url : "<?php echo site_url('create_user/ajax_delete')?>/"+id,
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
        var mobileno=$('#mobileno').val();
        var id=$('#id').val();
        $.post('<?php echo base_url();?>create_user/checkuser',{'mobileno':mobileno,'id':id},function (data){
         if(data)
         {
           $('.valid').html('<div style="color:red;"><i class="fa fa-times-circle-o"></i> Already exists</div>');
           $('#user').val('');
         }
         else
         { 
       <?php     if(@$menu=='edit'){?>
          
            var urls='<?php echo base_url();?>create_user/ajax_update';
          
          <?php } else{?>
          
            var urls='<?php echo base_url();?>create_user/ajax_add';
        <?php  }?>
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
             window.location.href='<?php echo base_url();?>create_user';
           }
           window.location.href='<?php echo base_url();?>create_user';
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
    <div class="modal-dialog" style="width: 90%;">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h3 class="modal-title">Person Form</h3>
        </div>
        <form  method="post" id="form" class="form-horizontal"  onsubmit="return validateForm();" >
          <div class="modal-body form">
            <input type="hidden" value="<?php echo @$result->id;?>" name="id" id="id" /> 
            <div class="form-body">
              <div class="col-md-12">
                <div class="col-md-6">
                <div class="form-group">
                  <label class="control-label col-md-3">User Id</label>
                  <div class="col-md-9">
                    <input name="userid" id="userid" value="<?php if($menu=='edit') {echo @$result->userid;}elseif($menu=='add'){echo $uid;}?>"  placeholder="User Id" class="form-control" type="text" readonly>
                    <span class="help-block"></span>
                    <div class="valid"></div>
                  </div>
                </div>
                 <div class="form-group">
                  <label class="control-label col-md-3">Name</label>
                  <div class="col-md-9">
                    <input name="name" id="name" value="<?php echo @$result->name;?>"  placeholder="Name" class="form-control" type="text" onkeypress="return lettersOnly(event)">
                    <span class="help-block"></span>
                    <!-- <div class="valid"></div> -->
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3">Designation</label>
                  <div class="col-md-9">
                    <input name="designation" id="designation"  value="<?php echo @$result->designation;?>" placeholder="Designation" class="form-control" type="text">
                    <span class="help-block"></span>
                    <!-- <div class="valid"></div> -->
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3">Mobile No</label>
                  <div class="col-md-9">
                    <input name="mobileno" id="mobileno" value="<?php echo @$result->mobileno;?>"  maxlength="10" placeholder="Mobile No" class="form-control" type="text" onkeypress="return isNumber(event)">
                    <span class="help-block"></span>
                    <div class="valid"></div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3">Email</label>
                  <div class="col-md-9">
                    <input name="email" id="email" value="<?php echo @$result->email;?>"  placeholder="Email" class="form-control" type="email">
                    <span class="help-block"></span>
                    <!-- <div class="valid"></div> -->
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3">Date Of Joining</label>
                  <div class="col-md-9">
                    <input name="doj" id="doj"  value="<?php echo @$result->doj;?>" placeholder="Date Of Joining" class="form-control datepicker-autoclose" type="text">
                    <span class="help-block"></span>
                    <!-- <div class="valid"></div> -->
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3">Username</label>
                  <div class="col-md-9">
                    <input name="username" id="username"  value="<?php echo @$result->username;?>"  placeholder="Username" class="form-control" type="text">
                    <span class="help-block"></span>
                    <!-- <div class="valid"></div> -->
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3">Password</label>
                  <div class="col-md-9">
                    <input name="password" id="password"  value="<?php echo @$result->password;?>" placeholder="Password" class="form-control" type="text">
                    <span class="help-block"></span>
                    <!-- <div class="valid"></div> -->
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="form-group">
                  <div class="col-md-1"></div>
                  <div class="col-md-3">
                    <label class="control-label"><strong>Select Menu Privileges</strong></label>
                    <div id="treeview-container">
                     <ul>
                        <li data-value="admin/dashboard" data-alt="Dashboard||licon-home">Dashboard</li>
                        <li>Profile
                          <ul>
                            <li data-value="admin/members_list/premium" data-alt="Profile||licon licon-users">Premium Members</li>
                            <li data-value="admin/members_list/free"  data-alt="Profile||licon licon-users">Free Members</li>
                          </ul>
                        </li>
                        <li data-value="admin/plans" data-alt="Premium Plans||licon licon-badge">Premium Plans</li>
                        <li data-value="admin/payment_list" data-alt="Payment List||fa fa-money">Payment List</li>
                        <li data-value="admin/expired_list" data-alt="Expired List||licon licon-clock">Expired List</li>

                        <li>Configuration
                          <ul>
                            <li data-value="admin/payment"  data-alt="Configuration||licon licon-wrench">Payment Setup</li>
                            <li data-value="admin/email_setup" data-alt="Configuration||licon licon-wrench">Email Setup</li>
                          </ul>
                        </li>
                        <li>Master
                          <ul>
                            <li data-value="admin/add_religion" data-alt="Master||licon licon-settings">Religion</li>
                            <li data-value="admin/add_caste"  data-alt="Master||licon licon-settings">Caste</li>
                            <li data-value="admin/add_subcaste"  data-alt="Master||licon licon-settings">Sub Caste</li>
                            <li data-value="admin/add_language"  data-alt="Master||licon licon-settings">Language</li>
                            <li data-value="admin/add_familyvalue" data-alt="Master||licon licon-settings">Family Value</li>
                            <li data-value="admin/add_familystatus"  data-alt="Master||licon licon-settings">Family Status</li>
                            <li data-value="admin/add_onbehalf"  data-alt="Master||licon licon-settings">On Behalf</li>
                          </ul>
                        </li>
                      </ul>
                      <input id="sub_menu_link" name="sub_menu_link" type="hidden" value="<?php //echo $this->validation->sub_menu_link;?>" />
                      <input id="selectedMainMenu" name="selectedMainMenu" type="hidden" value="<?php //echo $this->validation->selectedMainMenu;?>"  />
                      <input id="selectedSubMenu" name="selectedSubMenu" type="hidden" value="<?php //echo $this->validation->selectedSubMenu;?>"  />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" id="btnsave" class="btn btn-primary">Save</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
          </div>
        </div>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->
<script src="<?php echo base_url();?>assets/javascripts/treeview.js"></script>
<script src="<?php echo base_url();?>assets/javascripts/logger.js"></script>
<?php
// $ff="admin/dashboard,admin/members_list/premium,admin/members_list/free,admin/payment_list";
$ff=@$result->sub_menu_link;
if($ff!="")
{
$seldMenu = "'" . implode ( "', '", explode(",",$ff) ) . "'";
}
else
{
$seldMenu = "";
}
?>
<script>
  $(document).ready(function(){
     var sub = $('#sub_menu_link').val();
     <?php if(@$menu!='') {?>
      $('#modal_form').modal('show'); // show bootstrap modal
    $('.modal-title').text('Add User'); // Set Title to Bootstrap modal title
    <?php } ?>
    $('#treeview-container').treeview({
      debug : true,
      data : [<?php echo $seldMenu;?>]
    });
    $('#show-sub_menu_link').on('click', function(){
//$('#sub_menu_link').text($('#treeview-container').treeview('selectedValues'));
var selectedVal = $('#treeview-container').treeview('selectedValues');
console.log(selectedVal);
$('#sub_menu_link').val(selectedVal[0]);
$('#selectedMainMenu').val(selectedVal[1]);
$('#selectedSubMenu').val(selectedVal[2]);
});
    // $('#staffid').change(function(){   
    //   var eid=$('#staffid').val();
    //   $.post('<?php echo base_url();?>admin/staff/search_employee',{'eid':eid},function(data){
    //     var obj=jQuery.parseJSON(data);
    //     $('#staffname').val(obj.empname);
    //     $('#position').val(obj.emp_type);            
    //   });
    // });
  });
  function validateForm()
  {
    var selectedVal = $('#treeview-container').treeview('selectedValues');
    // console.log(sub);
    console.log(selectedVal);
    $('#sub_menu_link').val(selectedVal[0]);
    $('#selectedMainMenu').val(selectedVal[1]);
    $('#selectedSubMenu').val(selectedVal[2]);
  }
</script>
</body>
</html>