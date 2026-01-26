<style>
.nomargin
{
    font-size:17px;
}
.select2-container {
    box-sizing: border-box;
    display: inline-block;
    margin: 0;
    position: relative;
    vertical-align: middle;
}
.select2-container--default .select2-selection--multiple {
    background-color: transparent;
    border: none !important;
    border-radius: 0px !important;
    cursor: text;
    border-bottom: 1px solid #ccc !important;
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
    font-size: 11px;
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
    background-color: transparent;
    border: none;
    border-radius: 4px;
    cursor: text;
}
.select2-results__option {
    padding: 1px;
    user-select: none;
    -webkit-user-select: none;
    font-size: 12px;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-bottom: 1px solid #ccc;
    outline: 0;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: linear-gradient(
135deg
, #e00c84 0%,#a90771 50%,#5d0156 100%);
    color: white;
}
.select2-dropdown {
    background-color: white;
    border: 1px solid #aaa;
    border-radius: 4px;
    box-sizing: border-box;
    display: block;
    position: absolute;
    left: -100000px;
    width: 150px !important;
    z-index: 99;
}
</style>
<section class="edit_horoscope">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                 <div class="table-responsive">
                <form method="post" action="<?php echo base_url();?>home/insert">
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
                            <select class="form-control horoscopes" name="raasi_2[]" id="raasi_2" multiple>
                            <option value="">NOTHING</option>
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
                        <select class="form-control horoscopes" name="raasi_3[]" id="raasi_3" multiple>
                            <option value="">NOTHING</option>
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
                    </tr>
                    <tr>
                        <td>
                        <select class="form-control horoscopes" name="raasi_4[]" id="raasi_4" multiple>
                            <option value="">NOTHING</option>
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
                         <td colspan="2" rowspan="2" align="center" style="vertical-align:middle;">
                          <img src="<?php echo base_url()?>assets/images/horoscope-icon.png">
                           <h3 class="nomargin">ராசி</h3>
                      </td>
                      <td>
                          <select class="form-control horoscopes" name="raasi_5[]" id="raasi_5" multiple>
                            <option value="">NOTHING</option>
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
                    </tr>
                    <tr>
                      <td>
                      <select class="form-control horoscopes" name="raasi_6[]" id="raasi_6" multiple>
                            <option value="">NOTHING</option>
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
                          <select class="form-control horoscopes" name="raasi_7[]" id="raasi_7" multiple>
                            <option value="">NOTHING</option>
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
                      </tr>
                    <tr>
                        <td>
                        <select class="form-control horoscopes" name="raasi_8[]" id="raasi_8" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="raasi_9[]" id="raasi_9" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="raasi_10[]" id="raasi_10" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="raasi_11[]" id="raasi_11" multiple>
                            <option value="">NOTHING</option>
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
                            <option value="">NOTHING</option>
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
                        <select class="form-control horoscopes" name="amsam_1[]" id="amsam_1" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="amsam_2[]" id="amsam_2" multiple>
                            <option value="">NOTHING</option>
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
                        <select class="form-control horoscopes" name="amsam_3[]" id="amsam_3" multiple>
                            <option value="">NOTHING</option>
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
                    </tr>
                    <tr>
                        <td>
                        <select class="form-control horoscopes" name="amsam_4[]" id="amsam_4" multiple>
                            <option value="">NOTHING</option>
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
                         <td colspan="2" rowspan="2" align="center" style="vertical-align:middle;">
                          <img src="<?php echo base_url()?>assets/images/horoscope-icon.png">
                           <h3 class="nomargin">அம்சம்</h3>
                      </td>
                      <td>
                          <select class="form-control horoscopes" name="amsam_5[]" id="amsam_5" multiple>
                            <option value="">NOTHING</option>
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
                    </tr>
                    <tr>
                      <td>
                      <select class="form-control horoscopes" name="amsam_6[]" id="amsam_6" multiple>
                            <option value="">NOTHING</option>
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
                          <select class="form-control horoscopes" name="amsam_7[]" id="amsam_7" multiple>
                            <option value="">NOTHING</option>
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
                      </tr>
                    <tr>
                        <td>
                        <select class="form-control horoscopes" name="amsam_8[]" id="8" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="amsam_9[]" id="amsam_9" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="amsam_10[]" id="amsam_10" multiple>
                            <option value="">NOTHING</option>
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
                            <select class="form-control horoscopes" name="amsam_11[]" id="amsam_11" multiple>
                            <option value="">NOTHING</option>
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
                    </tr>
                </tbody>
            </table>
            
            
            <div algin="center">
                <button class="btn btn-info" type="submit">Submit</button>
                
            </div>
            </form>
            </div>
           </div>   
        </div>
    </div>
</section>


 