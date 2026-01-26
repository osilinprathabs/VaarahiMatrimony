<!DOCTYPE html>
<html class="fixed">
<head>
</head>
<body>
  <section class="body">
     <?php $this->load->view('includes/header');?>
     <section role="main" class="content-body">
       <header class="page-header">
          <h2>Setting</h2>
      </header>
      <section class="panel">
       <div class="panel-body table-responsive">
       <?php $users=$this->db->where('id',1)->get('profile_ex_status')->row();?>
         <form method="post" id="form-id" action="<?php echo base_url();?>settings/add">
          
               <table>
                 <tr>
                   <td style="width: 88px;">
                     Expire Date
                   </td>
                   <td>
                   <div class="col-sm-12">
    <select class="form-control" name="dosham">
        <option value="">Select</option>
        <option value="date" <?php if ($users->expire_status == 'date') echo 'selected'; ?>>Date</option>
        <option value="month" <?php if ($users->expire_status == 'month') echo 'selected'; ?>>Month</option>
        <option value="year" <?php if ($users->expire_status == 'year') echo 'selected'; ?>>Year</option>
    </select>
</div>

                   </td>
                   <td>
                     <input type="text" class="form-control datepicker-autoclose" id value="<?php echo $users->count;?>"
                      onkeypress="return onlyNumberKey(event)" name="fromdate" style="font-size:16px;width:143px;">
                   </td>
                   <td>
                     <button type="button" class="btn btn-primary"  onclick="this.form.submit()" style="margin-left:20px;">Save</button>
                    
                   </td>
                 </tr>
               </table>
           
           </form>
          
         </div>
       </section>
       <!-- end: page -->
     </section>
   </div>
 </section>

 <script>
     $("#btn").live("click",function(){  
      var fname = $("#dosham").val();  
      var lname = $("#lname").val();  
      $.ajax({  
         type:"POST",  
         url:"demo.php",  
         data:"fname="+fname+'&lname='+lname,  
         beforeSend: function(data){  
            alert("this test");  
         }  
      });  
   });  
   function onlyNumberKey(evt) {
     // Only ASCII character in that range allowed
     var ASCIICode = (evt.which) ? evt.which : evt.keyCode;
     if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57)) {
       return false;
     }
     return true;
   }
 </script>
</body>
</html>
