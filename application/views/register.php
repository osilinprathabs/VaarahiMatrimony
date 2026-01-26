<?php ini_set("memory_limit", -1); ?>
<style>
    #quick-cart-pay {
        border-radius: 50%;
        top: 35%;
        cursor: pointer;
        display: none;
        position: fixed;
        right: 15px;
        text-decoration: none;
        z-index: 99;
    }

    #grad1 {
        background-color: : #9C27B0;
    }

    .property .select2-container {
        box-sizing: border-box;
        display: inline-block;
        margin: 0;
        position: relative;
        vertical-align: middle;
        width: 100% !important;
        border: 1px solid #212121;
        margin-top: -24px;
        border-bottom: none;
        border-radius: 5px;
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #585757;
        border-radius: 4px;
        height: 52px !important;
        margin-bottom: 10px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #585757;
        line-height: 50px;
        height: 52px;
        padding-left: 15px;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%) !important;
        color: white;
    }

    #msform {
        text-align: center;
        position: relative;
        margin-top: 0px
    }

    #msform fieldset {
        background: white;
        border: 0 none;
        border-radius: 0.5rem;
        box-sizing: border-box;
        width: 100%;
        margin: 0;
        padding-bottom: 20px;
        position: relative
    }

    h4 {
        font-size: 27px;
        color: #a0066e;
        border-bottom: 1px solid #f5f5f5;
        margin-bottom: 25px;
    }

    .form-control {
        display: block;
        width: 100%;
        height: calc(1.5em + .75rem + 2px);
        padding: .375rem .75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #212121;
        border-radius: .25rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    #msform fieldset:not(:first-of-type) {
        display: none
    }

    select {
        word-wrap: normal;
        height: 53px !important;
    }

    #msform fieldset .form-card {
        text-align: left;
        padding: 0px 30px 30px;
    }

    textarea,
    input[type="text"],
    input[type="password"],
    input[type="datetime"],
    input[type="datetime-local"],
    input[type="date"],
    input[type="month"],
    input[type="time"],
    input[type="week"],
    input[type="number"],
    input[type="email"],
    input[type="url"],
    input[type="search"],
    input[type="tel"],
    input[type="color"],
    .uneditable-input,
    select {
        font-family: inherit;
        -webkit-transition: border linear .2s, box-shadow linear .2s;
        -moz-transition: border linear .2s, box-shadow linear .2s;
        -o-transition: border linear .2s, box-shadow linear .2s;
        transition: border linear .2s, box-shadow linear .2s;
        -webkit-border-radius: 0;
        -moz-border-radius: 0;
        border-radius: 0;
        vertical-align: middle;
        width: 100%;
        color: #000000;
        padding: 12px 15px;
        border-radius: 3px;
        font-weight: 400;
        background-color: #fff;
        text-transform: inherit;
        font-size: 17px;
        outline: none;
        line-height: inherit;
        letter-spacing: 0px;
        border: 1px solid #212121;
        margin-bottom: 10px;
    }

    #msform .action-button {
        width: 100px;
        background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%) !important;
        font-weight: bold;
        color: white;
        border: 0 none;
        border-radius: 0px;
        cursor: pointer;
        padding: 10px 5px;
        margin: 10px 5px
    }

    .form-card h3 {
        font-size: 27px;
        text-transform: uppercase;
        font-weight: 600;
        color: #890566;
        border-bottom: 1px solid #f5f5f5;
        margin-bottom: 30px;
    }

    #msform .action-button-previous {
        width: 100px;
        background: #616161;
        font-weight: bold;
        color: white;
        border: 0 none;
        border-radius: 0px;
        cursor: pointer;
        padding: 10px 5px;
        margin: 10px 5px
    }

    select.list-dt {
        border: none;
        outline: 0;
        border-bottom: 1px solid #ccc;
        padding: 2px 5px 3px 5px;
        margin: 2px
    }

    select.list-dt:focus {
        border-bottom: 2px solid skyblue
    }

    .card {
        z-index: 0;
        border: none;
        border-radius: 0.5rem;
        position: relative
    }

    .fs-title {
        font-size: 25px;
        color: #2C3E50;
        margin-bottom: 10px;
        font-weight: bold;
        text-align: left
    }

    #progressbar {
        margin-bottom: 5px;
        overflow: hidden;
        color: lightgrey
    }

    #progressbar .active {
        color: #000000
    }

    #progressbar li {
        list-style-type: none;
        font-size: 15px;
        width: 11%;
        float: left;
        position: relative
    }

    #progressbar #account:before {
        font-family: FontAwesome;
        content: "\f023"
    }

    #progressbar #personal:before {
        font-family: FontAwesome;
        content: "\f007"
    }

    #progressbar #payment:before {
        font-family: FontAwesome;
        content: "\f09d"
    }

    #progressbar #confirm:before {
        font-family: FontAwesome;
        content: "\f00c"
    }

    #progressbar li:before {
        width: 50px;
        height: 50px;
        line-height: 45px;
        display: block;
        font-size: 18px;
        color: #ffffff;
        background: lightgray;
        border-radius: 50%;
        margin: 0 auto 10px auto;
        padding: 2px
    }

    #progressbar li:after {
        content: '';
        width: 100%;
        height: 2px;
        background: lightgray;
        position: absolute;
        left: 0;
        top: 25px;
        z-index: -1
    }

    #progressbar li.active:before,
    #progressbar li.active:after {
        background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%) !important;
    }

    .card h2 {
        font-size: 30px;
        line-height: 30px;
        background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%) !important;
        color: #fff;
        margin: 0;
        padding: 19px 20px 5px;
    }

    .card p {
        background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%) !important;
        color: #fff;
        padding-bottom: 10px;
    }

    @media only screen and (max-width: 500px) {
        #msform fieldset .form-card {
            text-align: left;
            padding: 0px 13px 30px;
        }
    }
</style>

<style>
    .nomargin {
        font-size: 17px;
    }

    .table-bordered td,
    .table-bordered th {
        border: 1px solid #000;
        width: 25%;
        height: 100px !important;
    }

    .select2-container {
        box-sizing: border-box;
        display: inline-block;
        margin: 0;
        position: relative;
        vertical-align: middle;
        width: 100% !important;
    }

    body {
        font-family: 'Hind', sans-serif;
        font-weight: 400;
        font-size: 15px;
        line-height: 26px;
        color: #000;
        overflow-x: hidden;
    }

    .select2-container--default .select2-selection--multiple {
        background-color: white;
        border: none !important;
        border-radius: 0px !important;
        cursor: text;
        border-bottom: 1px solid #212121 !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #ffffff;
        border: 1px solid #fff;
        border-radius: 0px;
        cursor: default;
        float: left;
        margin-right: 2px;
        margin-top: 0px;
        padding: 0 0px;
        font-size: 14px;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border: none;
        outline: 0;
    }

    .select2-container--default .select2-results>.select2-results__options {
        max-height: initial;
        overflow-y: hidden;
        overflow-x: hidden;
        width: 100%;
    }

    .select2-container--default .select2-selection--multiple {
        background-color: white;
        border: none;
        border-radius: 4px;
        cursor: text;
    }

    .select2-container--open .select2-dropdown--below {
        border-top: 1px solid #212121;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
    }

    .select2-results__option {
        padding: 7px;
        user-select: none;
        -webkit-user-select: none;
        font-size: 15px;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-bottom: 1px solid #ccc;
        outline: 0;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #e00c84 0%, #a90771 50%, #5d0156 100%);
        color: white;
    }

    .select2-dropdown {
        background-color: white;
        border: 1px solid #212121;
        border-radius: 4px;
        box-sizing: border-box;
        display: block;
        position: absolute;
        left: -100000px;
        width: auto !important;
        z-index: 99;
    }

    .select2-hidden-accessible {
        border: 0 !important;
        clip: rect(0 0 0 0) !important;
        -webkit-clip-path: inset(50%) !important;
        clip-path: inset(50%) !important;
        height: 1px !important;
        overflow: hidden !important;
        padding: 0 !important;
        position: relative !important;
        width: 100% !important;
        white-space: nowrap !important;
    }
</style>

<section style="background-image: url('<?php echo base_url() ?>assets/images/logo/premium-services-bg.jpg');padding-top: 20px;padding-bottom: 20px;">
    <!-- MultiStep Form -->
    <div class="container" id="grad1">
        <div class="row justify-content-center mt-0">
            <div class="col-11 col-sm-9 col-md-7 col-lg-10 text-center p-0 mt-3 mb-2">
                <div class="card">
                    <h2><strong>REGISTER NOW</strong></h2>
                    <p>Fill all form field to go to next step</p>
                    <div class="row">
                        <div class="col-md-12 mx-0">
                            <form id="msform" name="msform" method="post" action="<?php echo base_url(); ?>register/insert" enctype="multipart/form-data">
                                <fieldset>
                                    <div class="form-card">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <h3 class="reg-head">Basic Details / அடிப்படை விவரங்கள்</h3>
                                            </div>
                                            <div class="col-lg-6">
                                                <label>Name / வரன் பெயர் <span style="color:red;">*</span></label>
                                                <span class="text-input"><input name="name" id="name" type="text" value="<?php echo $name; ?>" required>
                                                    <input name="insert_id" id="insert_id" type="hidden" value="<?php echo $insert_id; ?>">
                                                </span>
                                                <div id="name_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Gender / பாலினம் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <select name="gender" id="gender" required>
                                                        <option value="">Gender</option>
                                                        <option value="Male">Male / ஆண்</< /option>
                                                        <option value="Female">Female / பெண்</< /option>
                                                    </select>
                                                    <script>
                                                        document.msform.gender.value = '<?php echo $gender; ?>';
                                                    </script>
                                                </span>
                                                <div id="gender_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Email / மின்னஞ்சல் <span style="color:red;">*</span></label>
                                                <span class="text-input"><input name="email" id="email" type="text" value="<?php echo $emailid; ?>" required></span>
                                                <div id="email_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Phone Number / தொலைப்பேசி எண் <span style="color:red;">*</span></label>
                                                <span class="text-input"><input name="mobileno" id="mobileno" type="text" value="<?php echo $mobileno; ?>" readonly required></span>
                                                <div id="mobileno_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Date of Birth / பிறந்த தேதி <span style="color:red;">*</span> </label>
                                                <span class="text-input"><input class="form-control datepicker" name="dob" id="dob" type="text" style="height:52px;"></span>
                                                <div id="dob_valid"></div>
                                            </div>



                                            <div class="col-lg-6">
                                                <label> Time of Birth / பிறந்த நேரம் <span style="color:red;">*</span> </label>
                                                <span class="text-input"><input name="birth_time" id="birth_time" type="time" value="" required></span>
                                                <div id="birthtime_valid"></div>
                                            </div>


                                            <div class="col-lg-6">
                                                <label> Birth Place / பிறந்த இடம் <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <input name="birth_city" type="text" id="birth_city" value="" required>
                                                </span>
                                                <div id="birthcity_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Latitude / அட்சரேகை <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <input name="latitude" type="text" id="latitude" value="" required>
                                                </span>
                                                <div id="latitude_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Longitude / தீர்க்கரேகை <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <input name="longitude" type="text" id="longitude" value="" required>
                                                </span>
                                                <div id="longitude_valid"></div>
                                            </div>
                                            


                                            <div class="col-lg-6">
                                                <label> Profile Created For / உருவாக்கிய சுயவிவரம் <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <select class="form-control" name="onbehalf" id="onbehalf" required>
                                                        <option value="">Select</option>
                                                        <?php $onbehalfs = $this->db->get('onbehalf')->result_array();
                                                        foreach ($onbehalfs as $onbe) { ?>
                                                            <option value="<?php echo $onbe['id']; ?>"><?php echo $onbe['onbehalf']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                    <script>
                                                        document.msform.onbehalf.value = '<?php echo $onbehalf; ?>';
                                                    </script>
                                                </span>
                                                <div id="onbehalf_valid"></div>
                                            </div>


                                            <div class="col-lg-6">
                                                <label> Maritial Status / திருமண நிலை <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <select class="form-control" name="maritalstatus" id="maritalstatus" required>
                                                        <option value="">Select</option>
                                                        <?php $maritalstatus = $this->db->get('marital_status')->result_array();
                                                        foreach ($maritalstatus as $mar) { ?>
                                                            <option value="<?php echo $mar['marital_status']; ?>"><?php echo $mar['marital_status']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="maritalstatus_valid"></div>
                                            </div>


                                            <div class="col-lg-6">
                                                <label> RE MARRIAGE MEANS CHILDREN STATUS/ மறுமணம் எனில் குழந்தைகள் விபரம்</label>
                                                <span class="text-input">
                                                    <input name="no_of_child" type="text" id="no_of_child" value="">
                                                </span>
                                                <div id="birthcity_valid"></div>
                                            </div>


                                            <div class="col-md-6">
                                                <label> Mother Tongue / பேசும் மொழி <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <select name="language" id="language" required>
                                                        <option value="">Select </option>
                                                        <option value="Kannadam / கன்னடம்">Kannadam / கன்னடம் </option>
                                                        <option value="Telugu / தெலுங்கு">Telugu / தெலுங்கு</option>
                                                        <option value="Tamil / தமிழ்">Tamil / தமிழ்</option>
                                                    </select>
                                                </span>
                                                <div id="language_valid"></div>
                                            </div>
                                            
                                            <div class="col-lg-6">
                                            <table>
                                                <tr>
                                                    <th>Languages Known</th>
                                                    <th>Read</th>
                                                    <th>Write</th>
                                                    <th>Speak</th>
                                                </tr>
                                                <tr class="language-row">
                                                    <td>
                                                        <select name="languages_known" >
                                                            <option value="English">English</option>
                                                            <option value="Tamil">Tamil</option>
                                                            <option value="Telugu">Telugu</option>
                                                            <option value="Kannada">Kannada</option>
                                                        </select>
                                                    </td>
                                                    <td><input type="checkbox" name="checkbox1[]"></td>
                                                    <td><input type="checkbox" name="checkbox2[]"></td>
                                                    <td><input type="checkbox" name="checkbox3[]"></td>
                                                </tr>
                                            </table>
                                        <!--    <a href="" class="btn btn-primary" id="add-language">Add Language</a> -->
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Mobile No 2 </label>
                                                <span class="text-input"><input name="mobileno2" id="mobileno2" type="text" value=""></span>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Whatsapp Number <span style="color:red;">*</span></label>
                                                <span class="text-input"><input name="whatsapp_no" id="whatsapp_no" type="text" value="" required></span>
                                                <div id="whatsapp_no_valid"></div>
                                            </div>


                                        </div>

                                    </div>
                                    <input type="button" name="next" class="next action-button" value="Next" />
                                </fieldset>
                                <fieldset>
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h3 class="reg-head">Education and Professional Details / கல்வி மற்றும் தொழில்முறை விவரங்கள்
                                                </h3>
                                            </div>

                                            <?php $education = $this->db->get('education')->result_array(); ?>

                                            <div class="col-lg-6">
                                                <label> Education / கல்வி தகுதி <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <select class="form-control" name="education" id="educations" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($education as $row) {
                                                        ?>
                                                            <option value="<?php echo $row['education']; ?>"><?php echo $row['education']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="educations_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Institution Name / கல்வி நிறுவனம் பெயர்</label>
                                                <span class="text-input"><input name="education_detail" type="text" value=""></span>
                                            </div>
                                            <?php $emp = $this->db->get('employment')->result_array(); ?>
                                            <div class="col-lg-6">
                                                <label> Employed In / வேலை <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <select class="form-control" name="employment" id="employment" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($emp as $em) {
                                                        ?>
                                                            <option value="<?php echo $em['employment']; ?>"><?php echo $em['employment']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="employment_valid"></div>
                                            </div>

                                            <?php $occupation = $this->db->get('occupation')->result_array(); ?>
                                            <div class="col-lg-6">
                                                <label> Occupation / தொழில் <span style="color:red;">*</span> </label>
                                                <span class="text-input">
                                                    <select class="form-control" name="occupation" id="occupation" required>
                                                        <option value="" style="width:385px !important;">Select</option>
                                                        <?php foreach ($occupation as $row) { ?>
                                                            <option value="<?php echo $row['occupation']; ?>"><?php echo $row['occupation']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="occupation_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Company Name / நிறுவனத்தின் பெயர் </label>
                                                <span class="text-input"><input name="company_name" type="text" value=""></span>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Monthly Income / மாத வருமானம் <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <?php $currency_value = $this->db->get('currency_value')->result_array(); ?>
                                                    <select style="width:100%;" name="indian_currency_value" id="indian_currency_value" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($currency_value as $row) {
                                                        ?>
                                                            <option value="<?php echo $row['currency_value']; ?>"><?php echo $row['currency_value']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="indian_currency_value_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Company Location / நிறுவனத்தின் இருப்பிடம் </label>
                                                <span class="text-input">
                                                    <?php $country = $this->db->order_by('position', 'desc')->get('country')->result_array(); ?>
                                                    <select class="form-control" name="work_location" id="work_location">
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($country as $row) {
                                                        ?>
                                                            <option value="<?php echo $row['countryid']; ?>"><?php echo $row['country']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> State </label>
                                                <span class="text-input">
                                                    <select class="form-control" name="work_state" id="state">
                                                        <option value="">Select State</option>
                                                    </select>
                                                </span>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> City </label>
                                                <span class="text-input">
                                                    <select class="form-control" name="work_city" id="city">
                                                        <option value="">Select City</option>
                                                    </select>
                                                </span>
                                            </div>

                                        </div>
                                    </div>

                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                    <input type="button" name="next" class="next1 action-button" value="Next" />
                                </fieldset>
                                <fieldset>
                                    <div class="form-card">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <h3 class="reg-head">Personal Details / தனிப்பட்ட விவரங்கள்</h3>
                                            </div>


                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label> Height / உயரம் <span style="color:red;">*</span> </label>
                                                    <span class="text-input">
                                                        <?php $height = $this->db->get('height')->result_array(); ?>
                                                        <select class="form-control" name="height" id="height">
                                                            <option value="">Feet/Inches</option>
                                                            <?php
                                                            foreach ($height as $row) {
                                                            ?>
                                                                <option value="<?php echo $row['height']; ?>"><?php echo $row['height']; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </span>
                                                </span>
                                                <div id="height_valid"></div>
                                            </div>
                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label> Weight / எடை <span style="color:red;">*</span></label>
                                                    <span class="text-input">
                                                        <select class="form-control" id="weight" name="weight">
                                                            <option value="">Select</option>
                                                            <?php for ($i = 35; $i <= 150; $i++) { ?>
                                                                <option value="<?php echo $i; ?>"><?php echo $i; ?> Kgs</option>
                                                            <?php } ?>
                                                        </select>
                                                    </span>
                                                </span>
                                                <div id="weight_valid"></div>
                                            </div>
                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label>Body Type / உடல் அமைப்பு </label>
                                                    <span class="text-input">
                                                        <select class="form-control" id="body_type" name="body_type">
                                                            <option value="">Select</option>
                                                            <option value="Slim / ஒல்லியான">Slim / ஒல்லியான</option>
                                                            <option value="Athletic / திடகாத்திரமான">Athletic / திடகாத்திரமான</option>
                                                            <option value="Average / சராசரியான">Average / சராசரியான</option>
                                                            <option value="Heavy / பருமனாக">Heavy / பருமனாக</option>
                                                        </select>
                                                    </span>
                                                </span>
                                                <div id="body_type_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label>Color / நிறம் </label>
                                                    <span class="text-input">
                                                        <select class="form-control" id="complexion" name="complexion">
                                                            <option value="">Select</option>
                                                            <option value="Very Fair / மிகசிகப்பு">Very Fair / மிகசிகப்பு</option>
                                                            <option value="Fair / சிகப்பு">Fair / சிகப்பு</option>
                                                            <option value="Dark / கருப்பு">Dark / கருப்பு</option>
                                                            <option value="Wheatish Brown / மாநிறம்">Wheatish Brown / மாநிறம்</option>
                                                        </select>
                                                    </span>
                                                </span>
                                                <div id="complexion_valid"></div>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Physical Status / உடல் நிலை <span style="color:red;">*</span>
                                                </label>
                                                <span class="text-input select-text">
                                                    <select name="disability" id="disability">
                                                        <option value="">Select Status</option>
                                                        <option value="Normal / சராசரியான">Normal / சராசரியான </option>
                                                        <option value="Physical Challenged / மாற்றுத்திறனாளி">Physical Challenged / மாற்றுத்திறனாளி</option>
                                                    </select>
                                                </span>
                                                <div id="disability_valid"></div>
                                            </div>

                                            <div class="col-md-12">
                                                <h4>Upload Photo / புகைப்படம்</h4>
                                            </div>
                                            <div class="col-lg-6">
                                                <label> Upload Your Photo </label><br>
                                                <span class="text-input select-text" style="background-color:#f5f5f5;width: 100%;padding: 10px;border-radius: 3px;">
                                                    <span class="text-input"><input name="profile_img" id="profile_img" type="file" style="width: 100%;"></span>
                                                </span>
                                            </div>
                                            <div class="col-md-12">
                                                <h4>Aadhaar Card / புகைப்படம்</h4>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Upload Your Aadhaar Card </label><br>
                                                <span class="text-input select-text" style="background-color:#f5f5f5;width: 100%;padding: 10px;border-radius: 3px;">
                                                    <span class="text-input"><input onchange="loadFile(event)" name="aadhaar" id="aadhaar" type="file" style="width: 100%;" required></span>
                                                </span>
                                                <div class="holder">
                                                    <img id="output" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <h4>Passport / புகைப்படம்</h4>
                                            </div>
                                            <div class="col-lg-6">
                                                <label> Upload Your Passport </label><br>
                                                <span class="text-input select-text" style="background-color:#f5f5f5;width: 100%;padding: 10px;border-radius: 3px;">
                                                    <span class="text-input"><input name="passport" onchange="loadpassport(event)" id="passport" type="file" style="width: 100%;"></span>
                                                    <div class="holder">
                                                        <img id="input" />
                                                    </div>
                                                </span>
                                            </div>
                                            <div id="image_valid"></div>
                                        </div>
                                    </div>

                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                    <input type="button" name="make_payment" class="next2 action-button" value="Next" />

                                </fieldset>

                                <fieldset>
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h3 class="reg-head">Family Details / குடும்ப விவரங்கள்</h3>
                                            </div>

                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label>Father Name / தந்தை பெயர் <span style="color:red;">*</span></label>
                                                    <span class="text-input"><input name="father_name" id="father_name" type="text" value="" required></span>
                                                </span>
                                                <div id="father_name_valid"></div>
                                            </div>

                                            <div class="col-md-6" style="margin-bottom:5px;">
                                                <label>Father Status <span style="color:red;">*</span> </label>
                                                <br>
                                                <span class="text-input select-text">
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="father_status" value="Alive / உயிருடன்"> Alive / உயிருடன்
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="father_status" value="Not Alive / உயிருடன் இல்லை"> Not Alive / உயிருடன் இல்லை
                                                        </label>
                                                    </div>
                                                </span>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Father Caste / இனம் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <select name="caste" id="caste" required>
                                                        <option value="">Select Your Caste</option>
                                                        <?php $caste = $this->db->where('status', 1)->get('caste')->result_array();
                                                        foreach ($caste as $cas) { ?>
                                                            <option value="<?php echo $cas['id']; ?>"><?php echo $cas['caste']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="caste_valid"></div>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Father Subcaste / தந்தை வங்குசம்,குலம் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <select name="subcaste" id="subcaste" required>
                                                        <option value="">Select</option>
                                                    </select>
                                                </span>
                                                <div id="subcaste_valid"></div>
                                            </div>


                                            <div class="col-md-6">
                                                <label> Father Gotharam / தந்தை கோத்திரம்</label>
                                                <span class="text-input select-text">
                                                    <select name="father_gothram" id="father_gothram" class="form-control">
                                                        <option value="">Select</option>
                                                        <?php //$gotharam = $this->db->get('gotharam')->result_array(); 
                                                        // foreach($gotharam as $r) {
                                                        ?>
                                                        <!--  <option value="<?php //echo $r['id'];
                                                                                ?>"><?php //echo $r['gotharam'];
                                                                                                        ?></option> -->
                                                        <?php // } 
                                                        ?>
                                                    </select>
                                                </span>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Father Occupation / தந்தை தொழில்</label>
                                                <span class="text-input select-text">
                                                    <input name="father_occupation" id="father_occupation" type="text" value="">
                                                </span>
                                            </div>


                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label>Mother Name / தாய் பெயர் <span style="color:red;">*</span> </label>
                                                    <span class="text-input"><input name="mother_name" id="mother_name" type="text" required value=""></span>
                                                </span>
                                                <div id="mother_name_valid"></div>
                                            </div>

                                            <div class="col-md-6" style="margin-bottom:5px;">
                                                <label>Mother Status <span style="color:red;">*</span> </label>
                                                <br>
                                                <span class="text-input select-text">
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="mother_status" value="Alive / உயிருடன்"> Alive / உயிருடன்
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="mother_status" value="Not Alive / உயிருடன் இல்லை"> Not Alive / உயிருடன் இல்லை
                                                        </label>
                                                    </div>
                                                </span>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Mother Caste / இனம் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <select name="mother_caste" id="mother_caste" required>
                                                        <option value="">Select</option>
                                                        <?php foreach ($caste as $cas) { ?>
                                                            <option value="<?php echo $cas['id']; ?>"><?php echo $cas['caste']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="mother_caste_valid"></div>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Mother Subcaste / தாய் வங்குசம் ,குலம் <span style="color:red;">*</span></label>

                                                <span class="text-input select-text">
                                                    <select name="mother_subcaste" id="mother_subcaste" required>
                                                        <option value="">Select</option>
                                                    </select>
                                                </span>
                                                <div id="mother_subcaste_valid"></div>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Mother Gotharam / தாய் கோத்திரம்</label>
                                                <span class="text-input select-text">
                                                    <select name="mother_gothram" id="mother_gothram" class="form-control">
                                                        <option value="">Select</option>
                                                        <?php $gotharam = $this->db->get('gotharam')->result_array();
                                                        foreach ($gotharam as $r) {
                                                        ?>
                                                            <option value="<?php echo $r['id']; ?>"><?php echo $r['gotharam']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Mother Occupation / தாய் தொழில்</label>
                                                <span class="text-input select-text">
                                                    <input name="mother_occupation" type="text" value="">
                                                </span>
                                            </div>

                                            <div class="col-md-6">
                                                <label> No of Siblings / உடன்பிறப்புகளின் எண்ணிக்கை <span style="color:red;">*</span></label>

                                                <span class="text-input select-text">
                                                    <input name="no_of_siblings" id="no_of_siblings" type="text" value="" required>
                                                </span>
                                                <span>* EX;அண்ணன்-1, தங்கை-1</span>
                                                <div id="no_of_siblings_valid"></div>
                                            </div>

                                            <div class="col-md-6">
                                                <label> Siblings Marriage Status / உடன்பிறப்புகளின் திருமண நிலை <span style="color:red;">*</span> </label>
                                                <span class="text-input select-text">
                                                    <input type="text" name="no_of_siblings_married" id="no_of_siblings_married" required>
                                                </span>
                                                <span>EX;அண்ணன் திருமணம் ஆனவர், தங்கை திருமணம் ஆகாதவர்</span>
                                                <div id="no_of_siblings_married_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <span class="text-input select-text">
                                                    <label>Family Origion / குடும்ப பட்ட பெயர் </label>
                                                    <span class="text-input"><input name="family_origin" type="text" value=""></span>
                                                </span>

                                            </div>

                                            <div class="col-md-6">
                                                <label> Family Type / குடும்ப வகை </label>
                                                <span class="text-input select-text">
                                                    <select name="family_type">
                                                        <option value=""> Select</option>
                                                        <option value="Joint Family / கூட்டுக் குடும்பம்">Joint Family / கூட்டுக் குடும்பம் </option>
                                                        <option value="Nuclear Family / தனிக் குடும்பம்">Nuclear Family / தனிக் குடும்பம்</option>
                                                    </select>
                                                </span>
                                            </div>


                                        </div>
                                    </div>
                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                    <input type="button" name="make_payment" class="next3 action-button" value="Next" />
                                </fieldset>




                                <fieldset>
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h3 class="reg-head">Additional and Contact Details / கூடுதல் மற்றும் தொடர்பு விவரங்கள்</h3>
                                            </div>
                                            <div class="col-lg-6">
                                                <label> Property Details / சொத்து விவரங்கள் <span style="color:red;">*</span></label>
                                                <span class="text-input property">
                                                    <select name="assets[]" id="assets" required multiple>
                                                        <option value="OWN HOUSE/ சொந்தவீடு">OWN HOUSE/ சொந்தவீடு</option>
                                                        <option value="RENTAL HOUSE/ வாடகைவீடு">RENTAL HOUSE/ வாடகைவீடு</option>
                                                        <option value="EMPTY LAND/ காலி மனை">EMPTY LAND/ காலி மனை</option>
                                                        <option value="AGRI LAND/ விவசாய நிலம்">AGRI LAND/ விவசாய நிலம்</option>
                                                        <option value="CAR BANGALA/ கார், பங்களா">CAR BANGALA/ கார், பங்களா</option>

                                                    </select>
                                                </span>
                                                <div id="assets_valid"></div>
                                            </div>


                                            <div class="col-lg-6">
                                                <label>Gold Details / பவுன் விவரங்கள் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <input name="gold_details" type="text" id="gold_details" required onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))">
                                                </span>
                                                <span>மணமகன் என்றால் எதிர்ப்பார்ப்பு / மணமகள் என்றால் பவுன் விபரம்</span>
                                                <div id="gold_details_valid"></div>
                                            </div>

                                            <div class="col-md-12">
                                                <h3 class="reg-head">Contact Details</h3>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="comment">Address / முகவரி <span style="color:red;">*</span></label>
                                                <textarea class="form-control" name="address" id="address" rows="5" required id="address"></textarea>
                                                <div id="address_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Country / நாடு <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <?php $country = $this->db->order_by('position', 'desc')->get('country')->result_array(); ?>
                                                    <select class="form-control" name="country" id="country1" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($country as $row) {
                                                        ?>
                                                            <option value="<?php echo $row['countryid']; ?>"><?php echo $row['country']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="country1_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> State / மாநிலம் <span style="color:red;">*</span> </label>
                                                <span class="text-input">
                                                    <select class="form-control" name="state" id="state1" required>
                                                        <option value="">Select State</option>
                                                    </select>
                                                </span>
                                                <div id="state1_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> District / மாவட்டம் <span style="color:red;">*</span></label>
                                                <span class="text-input">
                                                    <select class="form-control" name="city" id="city1" required>
                                                        <option value="">Select District</option>
                                                    </select>
                                                </span>
                                                <div id="city1_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> City / ஊர் </label>
                                                <span class="text-input"><input name="village" type="text" value=""></span>
                                            </div>



                                        </div>
                                    </div>
                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                    <input type="button" name="make_payment" class="next4 action-button" value="Next" />
                                </fieldset>





                                <fieldset>
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h3 class="reg-head">Horoscope Details / ஜாதக விவரங்கள்</h3>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Raasi / ராசி <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <?php $raasi = $this->db->where('status', 1)->get('raasi')->result_array(); ?>
                                                    <select class="form-control" name="raasi" id="raasi" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($raasi as $row) {
                                                        ?>
                                                            <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="raasi_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Star / நட்சத்திரம் <span style="color:red;">*</span> </label>
                                                <span class="text-input select-text">
                                                    <?php $star = $this->db->where('status', 1)->get('star')->result_array(); ?>
                                                    <select class="form-control" name="star" id="star" required>
                                                        <option value="">Select</option>
                                                    </select>
                                                </span>
                                                <div id="star_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Laknam / லக்னம் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <?php $raasi = $this->db->where('status', 1)->get('raasi')->result_array(); ?>
                                                    <select class="form-control" name="laknam" id="laknam" required>
                                                        <option value="">Select</option>
                                                        <?php
                                                        foreach ($raasi as $row) {
                                                        ?>
                                                            <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="laknam_valid"></div>
                                            </div>



                                            <div class="col-lg-6">
                                                <label>Dhosam Type / தோஷம் <span style="color:red;">*</span></label>
                                                <span class="text-input select-text">
                                                    <select class="form-control" required name="dhosam_type" id="dhosam_type">
                                                        <option value="">Select</option>
                                                        <?php $dhosam = $this->db->where('status', 1)->get('dosham')->result_array();
                                                        foreach ($dhosam as $r) {
                                                        ?>
                                                            <option value="<?php echo $r['id']; ?>"><?php echo $r['dosham']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </span>
                                                <div id="dhosam_type_valid"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Dasa</label>
                                                <td>
                                                    <select class="form-control" name="dasa" id="dasa">
                                                        <option value="">Select</option>
                                                        <option value="சூரியன் மகா திசை">சூரியன் மகா திசை</option>
                                                        <option value="சந்திரன் மகா திசை">சந்திரன் மகா திசை</option>
                                                        <option value="செவ்வாய் மகா திசை">செவ்வாய் மகா திசை</option>
                                                        <option value="புதன் மகா திசை">புதன் மகா திசை</option>
                                                        <option value="குரு மகா திசை">குரு மகா திசை</option>
                                                        <option value="சுக்கரன் மகா திசை">சுக்கரன் மகா திசை</option>
                                                        <option value="சனி மகா திசை">சனி மகா திசை</option>
                                                        <option value="ராகு மகா திசை">ராகு மகா திசை</option>
                                                        <option value="கேது மகா திசை">கேது மகா திசை</option>
                                                    </select>
                                                </td>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Birth Balance Dasa / தசை இருப்பு <span style="color:red;">*</span></label>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label>Year / வருடம்</label>
                                                        <span class="text-input">
                                                            <select class="form-control" name="birth_year" id="birth_year" required>
                                                                <option value="">Select Year</option>
                                                                <?php for ($i = 0; $i < 21; $i++) { ?>
                                                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label>Month / மாதம்</label>
                                                        <span class="text-input">
                                                            <select class="form-control" name="birth_month" id="birth_month" required>
                                                                <option value="">Select Month</option>
                                                                <?php for ($i = 0; $i < 12; $i++) { ?>
                                                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label>Days / நாள்</label>
                                                        <span class="text-input">
                                                            <select class="form-control" name="birth_date" id="birth_date" required>
                                                                <option value="">Select Date</option>
                                                                <?php for ($i = 0; $i < 32; $i++) { ?>
                                                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </span>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-lg-6">
                                                <label> Upload Horoscope / ஜாதகம் பதிவேற்றவும் </label><br>
                                                <span class="text-input select-text" style="background-color:#f5f5f5;width: 100%;padding: 10px;border-radius: 3px;">
                                                    <span class="text-input"><input name="jathagam" id="jathagam" type="file" value="" style="width: 100%;" required></span>
                                                </span>
                                                <div id="jathagam_valid"></div>
                                            </div>

                                            <div class="col-md-12">
                                                <h3 class="reg-head" style="margin-top:20px;">Branch Details</h3>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Branch ID </label>
                                                <span class="text-input"><input name="branch_id" type="text" value=""></span>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Branch Name </label>
                                                <span class="text-input"><input name="branch_name" type="text" value=""></span>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="comment">Address / முகவரி</label>
                                                <textarea class="form-control" rows="5" name="branch_address"></textarea>
                                            </div>

                                            <div class="col-lg-6">
                                                <label> Contact Number </label>
                                                <span class="text-input"><input name="branch_contactno" type="text" value=""></span>
                                            </div>

                                        </div>
                                    </div>
                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                    <input type="button" name="make_payment" class="next5 action-button" value="Next" />

                                </fieldset>



                                <fieldset>
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h3 class="reg-head">Horoscope / ஜாதகம்</h3>
                                            </div>



                                            <div class="col-md-12">
                                                <div class="table-responsive">

                                                    <table class="table table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_12[]" id="raasi_12" multiple>
                                                                        <option value="" selec>NOTHING</option>
                                                                        <option value="Lagnam">லக்னம்/Lagnam</option>
                                                                        <option value="sun">சூரியன்/Sun</option>
                                                                        <option value="moon">சந்திரன்/Moon</option>
                                                                        <option value="mars">செவ்வாய்/Mars</option>
                                                                        <option value="raagu">ராகு/Raagu</option>
                                                                        <option value="jupiter">குரு/Jupiter</option>
                                                                        <option value="Saturn">சனி/Saturn</option>
                                                                        <option value="Mercury">புதன்/Mercury</option>
                                                                        <option value="Kethu">கேது/Kethu</option>
                                                                        <option value="Venus">சுக்கிரன்/Venus</option>
                                                                        <option value="Maanthi">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_1[]" id="raasi_1" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_2[]" id="raasi_2" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_3[]" id="raasi_3" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_4[]" id="raasi_4" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td colspan="2" rowspan="2" align="center" style="vertical-align:middle;">
                                                                    <img src="<?php echo base_url() ?>assets/images/horoscope-icon.png">
                                                                    <h3 class="nomargin">ராசி</h3>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_5[]" id="raasi_5" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_6[]" id="raasi_6" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_7[]" id="raasi_7" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_8[]" id="raasi_8" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_9[]" id="raasi_9" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_10[]" id="raasi_10" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="raasi_11[]" id="raasi_11" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_12[]" id="amsam_12" multiple>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_1[]" id="amsam_1" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_2[]" id="amsam_2" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_3[]" id="amsam_3" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_4[]" id="amsam_4" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td colspan="2" rowspan="2" align="center" style="vertical-align:middle;">
                                                                    <img src="<?php echo base_url() ?>assets/images/horoscope-icon.png">
                                                                    <h3 class="nomargin">அம்சம்</h3>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_5[]" id="amsam_5" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_6[]" id="amsam_6" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_7[]" id="amsam_7" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_8[]" id="8" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_9[]" id="amsam_9" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_10[]" id="amsam_10" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control horoscopes" name="amsam_11[]" id="amsam_11" multiple>
                                                                        <option value="">NOTHING</option>
                                                                        <option value="லக்னம்">லக்னம்/Lagnam</option>
                                                                        <option value="சூரியன்">சூரியன்/Sun</option>
                                                                        <option value="சந்திரன்">சந்திரன்/Moon</option>
                                                                        <option value="செவ்வாய்">செவ்வாய்/Mars</option>
                                                                        <option value="ராகு">ராகு/Raagu</option>
                                                                        <option value="குரு">குரு/Jupiter</option>
                                                                        <option value="சனி">சனி/Saturn</option>
                                                                        <option value="புதன்">புதன்/Mercury</option>
                                                                        <option value="கேது">கேது/Kethu</option>
                                                                        <option value="சுக்கிரன்">சுக்கிரன்/Venus</option>
                                                                        <option value="மாந்தி">மாந்தி/Maanthi</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                    <input type="submit" name="make_payment" class="action-button" value="Confirm" />
                                </fieldset>





                                <!--<fieldset>-->
                                <!-- <div class="form-card">-->
                                <!--   <div class="row">-->
                                <!--      <div class="col-lg-12 text-center" style="margin-bottom:40px;">-->
                                <!--          <img src="<?php echo base_url() ?>assets/images/bg-image/register-success.png" class="img-fluid" style="width: 500px;margin: 0 auto;text-align: center;">-->
                                <!--         <h1 style="font-size: 37px;line-height: 40px;margin-top: 50px;margin-bottom: 0px;color: #c00979;">Your Account Register Successfully</h1>-->
                                <!--  </div>-->


                                <!--</div>-->
                                <!--  </div>-->

                                <!--<input type="button" name="previous" class="previous action-button-previous" value="Previous" /> -->
                                <!--<input type="button" name="make_payment" class="next action-button" value="Confirm" />-->
                                <!--   </fieldset> -->




                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src) // free memory
        }
    };
    var loadpassport = function(event) {
        var output = document.getElementById('input');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src) // free memory
        }
    };
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#add-language").click(function() {
                var newRow = $(".language-row").first().clone();
                newRow.find('select').val('');  
                newRow.find('input[type="checkbox"]').prop('checked', false); 
                $(".language-row").last().after(newRow);
            });
        });
    </script>