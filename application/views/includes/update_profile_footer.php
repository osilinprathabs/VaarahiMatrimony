<script>
$(document).ready(function(){
    
   // $('#states_div').html('<select class="form-control"name="state" id="state"><option value="">Select Country</option></select>');
    $('#city_div').html('<select class="form-control"name="birth_place" id="birth_place"><option value="">Select State</option></select>');
    $('#city_divs').html('<select class="form-control"name="city" id="city"><option value="">Select State</option></select>');


var current_fs, next_fs, previous_fs; //fieldsets
var opacity;

$(".next").click(function(){
    
var name = $('#name').val();
var gender = $('#gender').val();
var dob = $('#dob').val();
var birth_time = $('#birth_time').val();
var birth_city = $('#birth_city').val();
var onbehalf = $('#onbehalf').val();
var maritalstatus = $('#maritalstatus').val();
var language = $('#language').val();
var whatsapp_no = $('#whatsapp_no').val();
if(name == '') {
    $('#name_valid').html('<span>Enter Name</span>');
    return;
}
if(gender == '') {
    $('#gender_valid').html('<span style="color:red;">Enter Gender</span>');
    return;
}
if(dob == '') {
    $('#dob_valid').html('<span style="color:red;">Enter DOB</span>');
    return;
}
if(birth_time == '') {
    $('#birthtime_valid').html('<span style="color:red;">Enter Birth Time</span>');
    return;
}
if(birth_city == '') {
    $('#birthcity_valid').html('<span style="color:red;">Enter Birth City</span>');
    return;
}
if(onbehalf == '') {
    $('#onbehalf_valid').html('<span style="color:red;">Enter Onbehalf</span>');
    return;
}
if(maritalstatus == '') {
    $('#maritalstatus_valid').html('<span style="color:red;">Enter Marital Status</span>');
    return;
}
if(language == '') {
    $('#language_valid').html('<span style="color:red;">Enter Language</span>');
    return;
}
if(whatsapp_no == '') {
    $('#whatsapp_no_valid').html('<span style="color:red;">Enter Whatsapp No</span>');
    return;
}


current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});

$(".next1").click(function(){
    

var educations = $('#educations').val();
var employment = $('#employment').val();
var occupation = $('#occupation').val();
var indian_currency_value = $('#indian_currency_value').val();

if(educations == '') {
    $('#educations_valid').html('<span style="color:red;">Enter Education</span>');
    return;
}
if(employment == '') {
    $('#employment_valid').html('<span style="color:red;">Enter Employment</span>');
    return;
}
if(occupation == '') {
    $('#occupation_valid').html('<span style="color:red;">Enter Occupation</span>');
    return;
}
if(indian_currency_value == '') {
    $('#indian_currency_value_valid').html('<span style="color:red;">Enter Salary</span>');
    return;
}


current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});

$(".next2").click(function(){
    
var height = $('#height').val();
var weight = $('#weight').val();
//var body_type = $('#body_type').val();
//var complexion = $('#complexion').val();
var disability = $('#disability').val();

if(height == '') {
    $('#height_valid').html('<span style="color:red;">Enter Height</span>');
    return;
}
if(weight == '') {
    $('#weight_valid').html('<span style="color:red;">Enter Weight</span>');
    return;
}
// if(body_type == '') {
//     $('#body_type_valid').html('<span style="color:red;">Enter Body Type</span>');
//     return;
// }
// if(complexion == '') {
//     $('#complexion_valid').html('<span style="color:red;">Enter Complexion</span>');
//     return;
// }
if(disability == '') {
    $('#disability_valid').html('<span style="color:red;">Enter Disability</span>');
    return;
}


current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});


$(".next3").click(function(){
    
var father_name = $('#father_name').val();
var caste = $('#caste').val();
var subcaste = $('#subcaste').val();
var mother_name = $('#mother_name').val();
var mother_caste = $('#mother_caste').val();
var mother_subcaste = $('#mother_subcaste').val();
var no_of_siblings = $('#no_of_siblings').val();
var no_of_siblings_married = $('#no_of_siblings_married').val();

if(father_name == '') {
    $('#father_name_valid').html('<span style="color:red;">Enter Father Name</span>');
    return;
}
if(caste == '') {
    $('#caste_valid').html('<span style="color:red;">Enter Caste</span>');
    return;
}
if(subcaste == '') {
    $('#subcaste_valid').html('<span style="color:red;">Enter Subcaste</span>');
    return;
}
if(mother_name == '') {
    $('#mother_name_valid').html('<span style="color:red;">Enter Mother Name</span>');
    return;
}
if(mother_caste == '') {
    $('#mother_caste_valid').html('<span style="color:red;">Enter Mother Caste</span>');
    return;
}
if(mother_subcaste == '') {
    $('#mother_subcaste_valid').html('<span style="color:red;">Enter Mother Subcaste</span>');
    return;
}
if(no_of_siblings == '') {
    $('#no_of_siblings_valid').html('<span style="color:red;">Enter No Of Siblings</span>');
    return;
}
if(no_of_siblings_married == '') {
    $('#no_of_siblings_married_valid').html('<span style="color:red;">Enter No of Siblings Married</span>');
    return;
}


current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});

$(".next4").click(function(){
var assets = $('#assets').val();
var gold_details = $('#gold_details').val();    
var address = $('#address').val();
var country1 = $('#country1').val();
var state1 = $('#state1').val();
var city1 = $('#city1').val();

if(assets == '') {
    $('#assets_valid').html('<span style="color:red;">Enter Assets</span>');
    return;
}
if(gold_details == '') {
    $('#gold_details_valid').html('<span style="color:red;">Enter Gold Details</span>');
    return;
}
if(address == '') {
    $('#address_valid').html('<span style="color:red;">Enter Address</span>');
    return;
}

if(country1 == '') {
    $('#country1_valid').html('<span style="color:red;">Enter Country</span>');
    return;
}
if(state1 == '') {
    $('#state1_valid').html('<span style="color:red;">Enter State</span>');
    return;
}
if(city1 == '') {
    $('#city1_valid').html('<span style="color:red;">Enter City</span>');
    return;
}


current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});



$(".next5").click(function(){
var raasi = $('#raasi').val();
var star = $('#star').val();    
var laknam = $('#laknam').val();
var dhosam_type = $('#dhosam_type').val();
var jathagam = $('#jathagam').val();


if(raasi == '') {
    $('#raasi_valid').html('<span style="color:red;">Enter Raasi</span>');
    return;
}
if(star == '') {
    $('#star_valid').html('<span style="color:red;">Enter Star</span>');
    return;
}
if(laknam == '') {
    $('#laknam_valid').html('<span style="color:red;">Enter Laknam</span>');
    return;
}

if(dhosam_type == '') {
    $('#dhosam_type_valid').html('<span style="color:red;">Enter Dhosam</span>');
    return;
}
if(jathagam == '') {
    $('#jathagam_valid').html('<span style="color:red;">Enter Jathagam</span>');
    return;
}



current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});

$(".next6").click(function(){
// var raasi = $('#raasi').val();
// var star = $('#star').val();    
// var laknam = $('#laknam').val();
// var dhosam_type = $('#dhosam_type').val();


// if(raasi == '') {
//     $('#raasi_valid').html('<span style="color:red;">Enter Raasi</span>');
//     return;
// }
// if(star == '') {
//     $('#star_valid').html('<span style="color:red;">Enter Star</span>');
//     return;
// }
// if(laknam == '') {
//     $('#laknam_valid').html('<span style="color:red;">Enter Laknam</span>');
//     return;
// }

// if(dhosam_type == '') {
//     $('#dhosam_type_valid').html('<span style="color:red;">Enter Dhosam</span>');
//     return;
// }



current_fs = $(this).parent();
next_fs = $(this).parent().next();

//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 600
});
});

$(".previous").click(function(){

current_fs = $(this).parent();
previous_fs = $(this).parent().prev();

//Remove class active
$("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

//show the previous fieldset
previous_fs.show();

//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
previous_fs.css({'opacity': opacity});
},
duration: 600
});
});

$('.radio-group .radio').click(function(){
$(this).parent().find('.radio').removeClass('selected');
$(this).addClass('selected');
});

$(".submit").click(function(){
return false;
})

});  


$("#work_location").change(function(){
 var country_id=$('#work_location').val();
 $.ajax({
       type:'POST',
       data:{country_id:country_id},
       url:"<?php echo base_url('register/getstate')?>",
       success:function(result)
       {
               $("#state option:gt(0)").remove(); 
               $('#state').find("option:eq(0)").html("Select state");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#state').append(option);
            });
       }
 });
});


$("#birth_state").change(function(){
 var state_id=$('#birth_state').val();
 $.ajax({
       type:'POST',
       data:{state_id:state_id},
       url:"<?php echo base_url('register/getcity')?>",
       success:function(result)
       {
                $("#birth_city option:gt(0)").remove(); 
               $('#birth_city').find("option:eq(0)").html("Select City");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#birth_city').append(option);
            });
       }
 });
});

$("#state").change(function(){
 var state_id=$('#state').val();
 $.ajax({
       type:'POST',
       data:{state_id:state_id},
       url:"<?php echo base_url('register/getcitys')?>",
       success:function(result)
       {
                $("#city option:gt(0)").remove(); 
               $('#city').find("option:eq(0)").html("Select City");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#city').append(option);
            });

       }
 });
});



 var country_id=$('#country1').val();
 console.log(country_id);
 $.ajax({
       type:'POST',
       data:{country_id:country_id},
       url:"<?php echo base_url('register/getstate')?>",
       success:function(result)
       {
               $("#state1 option:gt(0)").remove(); 
               $('#state1').find("option:eq(0)").html("Select state");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#state1').append(option);
            });
       }
 });
 $("#country1").change(function(){
      var country_id=$('#country1').val();
 $.ajax({
       type:'POST',
       data:{country_id:country_id},
       url:"<?php echo base_url('register/getstate')?>",
       success:function(result)
       {
               $("#state1 option:gt(0)").remove(); 
               $('#state1').find("option:eq(0)").html("Select state");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#state1').append(option);
            });
       }
 });
 });
 




 var state_id=$('#state1').val();
 $.ajax({
       type:'POST',
       data:{state_id:state_id},
       url:"<?php echo base_url('register/getcity')?>",
       success:function(result)
       {
                $("#city1 option:gt(0)").remove(); 
               $('#city1').find("option:eq(0)").html("Select City");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#city1').append(option);
            });
       }
 });
 
$("#state1").change(function(){
   
  var state_id=$('#state1').val();
 $.ajax({
       type:'POST',
       data:{state_id:state_id},
       url:"<?php echo base_url('register/getcity')?>",
       success:function(result)
       {
                $("#city1 option:gt(0)").remove(); 
               $('#city1').find("option:eq(0)").html("Select City");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#city1').append(option);
            });
       }
 });
  
});
  

$('#caste').change(function(){
  var caste = $('#caste').val();
  if(caste != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>register/getsubcaste",
    method:"POST",
    data:{caste:caste},
    success:function(data)
    {
	$('#subcaste').html(data);
    }
   });
   
   $.ajax({
    url:"<?php echo base_url(); ?>register/getgotharam",
    method:"POST",
    data:{caste:caste},
    success:function(result)
       {
               $("#father_gothram option:gt(0)").remove(); 
               $('#father_gothram').find("option:eq(0)").html("Select Gotharam");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#father_gothram').append(option);
            });
       }
   });
  }
  else
  {
   $('#subcaste').html('<option value="">Select Caste</option>');
   $('#father_gothram').html('<option value="">Select Gotharam</option>');
  }
 });
 
 
 $('#mother_caste').change(function(){
  var caste = $('#mother_caste').val();
  if(caste != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>register/getsubcaste",
    method:"POST",
    data:{caste:caste},
    success:function(data)
    {
	$('#mother_subcaste').html(data);
    }
   });
   
   $.ajax({
    url:"<?php echo base_url(); ?>register/getgotharam",
    method:"POST",
    data:{caste:caste},
    success:function(result)
       {
               $("#mother_gothram option:gt(0)").remove(); 
               $('#mother_gothram').find("option:eq(0)").html("Select Gotharam");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#mother_gothram').append(option);
            });
       }
   });
  }
  else
  {
   $('#mother_subcaste').html('<option value="">Select Caste</option>');
   $('#mother_gotharam').html('<option value="">Select Gotharam</option>');
  }
 });
 
 
 $("#partner_country").change(function(){
 var country_id=$('#partner_country').val();
 $.ajax({
       type:'POST',
       data:{country_id:country_id},
       url:"<?php echo base_url('register/getstate')?>",
       success:function(result)
       {
               $("#partner_state option:gt(0)").remove(); 
               $('#partner_state').find("option:eq(0)").html("Select state");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#partner_state').append(option);
            });
       }
 });
});


$("#partner_state").change(function(){
 var state_id=$('#partner_state').val();
 $.ajax({
       type:'POST',
       data:{state_id:state_id},
       url:"<?php echo base_url('register/getcity')?>",
       success:function(result)
       {
                $("#partner_city option:gt(0)").remove(); 
               $('#partner_city').find("option:eq(0)").html("Select City");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#partner_city').append(option);
            });
       }
 });
});


$("#raasi").change(function(){
 var raasi=$('#raasi').val();
 $.ajax({
       type:'POST',
       data:{raasi:raasi},
       url:"<?php echo base_url('register/getstar')?>",
       success:function(result)
       {
                $("#star option:gt(0)").remove(); 
               $('#star').find("option:eq(0)").html("Select Star");
               var obj=jQuery.parseJSON(result);
               $(obj).each(function()
               {
                var option = $('<option />');
                option.attr('value', this.value).text(this.label);           
                $('#star').append(option);
            });
       }
 });
});


 
 $('#partner_caste').change(function(){
  var caste = $('#partner_caste').val();
  if(caste != '')
  {
  $.ajax({
    url:"<?php echo base_url(); ?>register/getsubcastes",
    method:"POST",
    data:{caste:caste},
    success:function(data)
    {
	$('#partner_subcaste').html(data);
    }
  });
  }
  else
  {
  $('#partner_subcaste').html('<option value="">Select Caste</option>');   
  }
 });

</script>
