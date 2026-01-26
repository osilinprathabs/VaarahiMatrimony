<script>
$(document).ready(function() {
    $('#saveBtn').prop('disabled', true);
    $('#btn_otp').prop('disabled',true);
});
$('#password').change(function() {
   check_password(); 
});
// $('#confirm_password').change(function() {
//   check_password(); 
// });

function check_password()
{
    var password         = $('#password').val();
    // var confirm_password = $('#confirm_password').val();
    
}

$('#mobileno').keyup(function() {
    var mobileno = $('#mobileno').val();
    var count = mobileno.toString().length;
    if(count == 10) { 
   $.ajax({
    url:"<?php echo base_url(); ?>register/check_mobileno",
    method:"POST",
    data:{mobileno:mobileno},
    success:function(data)
    {
	    if(data == 'Yes') {
	        //$('#mobileno_valid').html('<span style="color:red;">Mobile no Already Exit!</span>');
	        alert('Mobile no Already Exit!');
	    } else {
	        $('#btn_otp').prop('disabled',false);
	    }
    }
   });
} else {
        
    }
});

$('#otp').keyup(function() {
   var otp1 = $('#otps').val();
   var otp  = $('#otp').val();
 //  alert(otp);
   if(parseInt(otp1) == parseInt(otp)) {
       $('#saveBtn').prop('disabled', false);
   } else {
       $('#saveBtn').prop('disabled', true);
   }
});

</script>