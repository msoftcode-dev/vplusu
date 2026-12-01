<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){ echo $flash; }?>
  <?=form_open("student/create/{$id}");?>
  <input type="hidden" id="hiddenID" value="<?=$id;?>">
   <?php 
if($img!=""){
                $check = 'checked';
                $display = "block";
            }else{
                $check ="";
                $display = "none";
            }
if(is_numeric($id)){
                  $image2 = "images/".$img;
                  $img_val = $img;
                }else
                {
                  $image2 = "img/no-image.png";
                   $img_val = "";
                }
    ?>
    <div class="row">
        <div class="col-lg-12 col-md-12 addStudents">
            <div class="card border-left-info shadow h-100 border-radius-0">
                <div class="card-header">
                    <h4 class="title margin-0 text-danger"><?=$heading;?></h4>
                </div>
                <div class="card-body">
                       <div class="row">
                        <div class="col-md-4">
                        <div class="checkForShowImage">
                        <div class="form-group">
                        <label class="checkbox-label">
                            <input class="showPicElement" id="indeterminate-checkbox" type="checkbox" <?=$check;?> >
                            <span>Upload Student Picture ? <i class="fas fa-fw fa-check text-danger"></i> here !</span>
                            </label>
                        </div>
                        </div>
                        <div class="ShowHideElement" style="display:<?=$display;?>">
                        <p>Student Image</p>
                          
                        <a id="ModalTab" ><img src="<?php if($img_val==NULL){echo "img/placeholder.png";}else{ echo $image2;}?>" alt="" id="prev_img" class="placeholder"></a>
                        <br>
                        <a class="btn btn-danger text-white sl hider-tab" id="apagar">Remove Picture</a>
                        <input type="hidden" value="<?=$img_val;?>" class="form-control" id="img_name" name="img">
                    </div>
                        </div>
                    </div>
                   <div class="row">
                           <div class="col-md-12">
                               <div class="card-title">
                               <h6 class="margin-0 text-danger card-header border-radius-0">Official Details</h6>
                           </div>
                           </div>
                       </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                    <label>Student Roll No. <span class="showErrorRollNo"></span></label>
                                    <input type="text" class="form-control form-control-user checkRollNo" name="roll_no" placeholder="Student Roll No." value="<?=$roll_no;?>" autocomplete="off" required>
                                </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                    <label>Registration No. <span class="showErrorRegNo"></span></label>
                                    <input type="text" class="form-control form-control-user checkRegNo" name="reg_no" placeholder="Student Registration No." value="<?=$reg_no;?>" autocomplete="off" required>
                                </div>
                        </div>
                         <div class="col-md-3">
                                <div class="form-group">
                                    <label for="dateofAdd">Admission Date</label>
                                    <input type="text" class="form-control form-control-date" placeholder="Student's Addmission Date" name="admission_date" value="<?=$admission_date;?>" id="dateofAdd" required>
                                </div>
                                   </div>
                                   <div class="col-md-3">
                                       <div class="form-group">
                                     <label>Student Status</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control drop-choose form-control-select','required'=>'required'];
                                    $option = array(
                                    ""=>"Select Student's Status",
                                        "1"=>"Active",
                                        "0"=>"Deactive"
                                    );
                                    echo form_dropdown('status', $option, $status, $extra_data);
                                    ?>
                                </div>
                                   </div>
                    </div>
                      <div class="row">                           
                                   <div class="col-md-3">
                                       <div class="form-group">
                                        <label for="state">Class</label>
                                        <?php
                                        $extra_data = ['class'=>'form-control form-control-select','required'=>'required','id'=>'class'];
                                        echo form_dropdown('class', $class_name, $class, $extra_data);
                                        ?>
                                        </div> 
                                   </div> 
                                   <div class="col-md-3">
                                       <div class="form-group">
                                        <label for="state">Course</label>
                                        <?php
                                        $extra_data = ['class'=>'form-control drop-choose form-control-select','required'=>'required'];
                                        echo form_dropdown('course', $course_name, $course, $extra_data);
                                        ?>
                                        </div> 
                                   </div>
                                   <div class="col-md-3">
                                       <div class="form-group">
                                        <label for="batch">Batch</label>
                                        <?php
                                        $extra_data = ['class'=>'form-control form-control-select','required'=>'required','id'=>'batch'];
                                        echo form_dropdown('batch', $batch_name, $batch, $extra_data);
                                        ?>
                                        </div> 
                                   </div>
                                <div class="col-md-3">
                                 <div class="form-group">
                                        <label for="Session">Session Year</label>
                                        <?php
                                        $extra_data = ['class'=>'form-control form-control-select','required'=>'required','id'=>'session'];
                                        echo form_dropdown('session', $sess_year, $session, $extra_data);
                                        ?>
                                        </div> 
                            </div>   
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>School Name & Address</label>
                                    <input type="text" class="form-control form-control-user" name="school_name" placeholder="School Name & Address" value="<?=$school_name;?>" required>
                                </div>
                            </div>
                        </div>
                         <div class="row">
                           <div class="col-md-12">
                               <div class="card-title">
                               <h6 class="margin-0 text-danger card-header border-radius-0">Choose Subjects</h6>
                           </div>
                           </div>
                       </div>
                        <div class="row">
                          <?php if(is_numeric($id) and $subjects == TRUE){ ?>
                          <?php if($subject->num_rows()){ ?>
                           <?php foreach($subject->result() as $key => $sub): ?>  
                           <div class="col-md-2">
                            <p>
                            <label class="checkbox-label">
                            <input id="indeterminate-checkbox" type="checkbox" name="subjects[]" value="<?=$sub->id;?>" <?php if(in_array($sub->id, $subjects)){ echo "checked"; } ?>>
                            <span><?=$sub->subject_name;?></span>
                            </label>
                            </p>
                           </div> 
                           <?php endforeach; } } else{ ?> 
                           <?php if($subject->num_rows()){ ?>
                           <?php foreach($subject->result() as $key => $subs): ?>            
                           <div class="col-md-2">
                            <p>
                            <label class="checkbox-label">
                            <input id="indeterminate-checkbox" type="checkbox" name="subjects[]" value="<?=$subs->id;?>">
                            <span><?=$subs->subject_name;?></span>
                            </label>
                            </p>
                           </div>
                           <?php endforeach; } } ?> 
                        </div>
                       <div class="row">
                           <div class="col-md-12">
                               <div class="card-title">
                               <h6 class="margin-0 text-danger card-header border-radius-0">Personal Details</h6>
                           </div>
                           </div>
                       </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Student Name</label>
                                    <input type="text" class="form-control form-control-user" name="student_name" placeholder="Student Name" value="<?=$student_name;?>" required>
                                </div>
                                   
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Gender</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control drop-choose form-control-select','required'=>'required'];
                                    $option = array(
                                    ""=>"Select Gender",
                                    "female"=>"Female",
                                    "male"=>"Male"
                                    );
                                    echo form_dropdown('gender', $option, $gender, $extra_data);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                            <div class="form-group">
                                    <label>Father Name</label>
                                    <input type="text" class="form-control form-control-user" name="father_name" placeholder="Father Name" value="<?=$father_name;?>" required id="getFatherName">
                                </div>

                            </div>
                        </div>
                     <div class="row">
                         <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Mother Name</label>
                                    <input type="text" class="form-control form-control-user" placeholder="Mother Name" name="mother_name" value="<?=$mother_name;?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dateofbirth">Student's Date of Birth</label>
                                    <input type="text" class="form-control form-control-date" placeholder="Student's Date of Birth" name="dob" value="<?=$dob;?>" required id="dateofbirth">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Caste/Category</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control drop-choose form-control-select','required'=>'required'];
                                    $option = array(
                                    ""=>"Select Student's caste/category",
                                        "S.C"=>"S.C",
                                        "S.T"=>"S.T",
                                        "B.C"=>"B.C",
                                        "B.C(A)"=>"B.C(A)",
                                        "B.C(B)"=>"B.C(B)",
                                        "General"=>"General"
                                    );
                                    echo form_dropdown('category', $option, $category, $extra_data);
                                    ?>
                                </div>
                            </div>
                     </div>
                       <div class="row">
                           <div class="col-md-12">
                               <div class="card-title">
                               <h6 class="margin-0 text-danger card-header border-radius-0">Communication Details</h6>
                           </div>
                           </div>
                       </div>
                       <div class="row">
                           <div class="col-md-4">
                               <div class="form-group">
                                    <label class="showMe">Student's Mobile No</label>
                                    <input type="text" class="form-control form-control-user checkMobile" name="mobile_no" placeholder="Mobile No" value="<?=$mobile_no;?>" required>
                                </div>
                           </div>
                           <div class="col-md-8">
                                <div class="form-group">
                                    <label>Student's Email ID</label>
                                    <input type="text" class="form-control form-control-user" name="email" placeholder="Student's Email ID" value="<?=$email;?>" required>
                                </div>
                            </div>
                       </div>
                       <div class="row">
                       <div class="col-md-4">
                               <div class="form-group">
                                    <label for="f_mobile"><i class="fab fa-whatsapp whatsapp_text_color fa-lg"></i> Father's Whatsapp No </label> <span class="showErrorPn"></span>
                                    <input type="text" class="whatsapp_box_color form-control form-control-user father_mobile" name="parents_mobile" placeholder="Father Mobile No." value="<?=$parents_mobile;?>" id="getFatherMobileNo">
                                    <?php if($whatsapp_status == "verified"){ echo '<i class="far fa-check-circlewhatsapp_text_color"></i> Verifed';}
                                    else if($whatsapp_status == "failed"){
                                        echo '<i class="fas fa-exclamation-triangle text-danger"></i> Not Valid No.';
                                    }else{ ?> 
                                    <!-- <a href="javascript:void(0);" class="whatsaap_verification_process text-danger" >Verify Whatsapp No.</a> -->
                                    <?php } ?>
                                    <input type="hidden" name="whatsapp_status" id="whatsappStatus" value="<?=$whatsapp_status;?>">
                                </div>
                           </div>
                           <div class="col-md-4">
                            
                               <div class="form-group">
                                    <label class="mother_no">Mother's Mobile No</label>
                                    <input type="text" class="form-control mother_mobile form-control-user" name="mother_mobile" placeholder="Mother Mobile No." value="<?=$mother_mobile;?>">
                                </div>
                           </div>
                            <div class="col-md-4">
                               <div class="form-group">
                                    <label for="Aadhar">Student's Aadhar No. <span class="showErrorAadharNo"></span></label>
                                    <input type="text" class="form-control form-control-user checkAadharNo" name="aadhar_no" placeholder="Aadhar Card no." value="<?=$aadhar_no;?>" autocomplete="off" required>
                                </div>
                           </div>
                       </div>
                       <div class="row">
                           <div class="col-md-6">
                               <div class="row">
                                   <div class="col-md-12">
                                    <div class="form-group">
                                    <label for="Address">Permanent Residential Address</label>
                                    <textarea name="address" id="Address" class="form-control form-control-textarea" placeholder="Type Student's Permanent Residential Address"><?=$address;?></textarea>
                                    </div>
                                   </div>
                               </div>
                               
                           </div>
                           <div class="col-md-6">
                              <div class="row">
                                   <div class="col-md-12">
                                      <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" class="form-control form-control-user" name="city" placeholder="City Name" value="<?=$city;?>" autocomplete="off" required>
                                        </div> 
                                     </div>
                                   <div class="col-md-12">
                                       <div class="form-group">
                                        <label for="state">State</label>
                                        <?php
                                        $extra_data = ['class'=>'form-control form-control-select','required'=>'required','id'=>'state'];
                                        echo form_dropdown('state', $state_name, $state, $extra_data);
                                        ?>
                                        </div> 
                                   </div>
                                   <div class="col-md-12">
                                       <div class="form-group">
                                        <label for="pincode">Pincode</label>
                                        <input type="text" class="form-control form-control-user" name="pincode" placeholder="Pincode" value="<?=$pincode;?>" autocomplete="off" required>
                                        </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                       
                        
                        <div class="text-center">
                           <br>
                           <?php if($subject->num_rows()){ ?>
                            <button type="submit" name="submit" value="Submit" class="btn btn-success btn-fill btn-wd" id="takeAction"><?=$save_btn;?></button>
                            <?php }else{ ?> 
                                <h5 class="text-danger">Please add class/course/batch/session year/subjects first!!</h5>
                                <?php }?>
                        </div>
                        <br>
                        <div class="clearfix"></div>
                         
                          
                </div>
            </div>
        </div>
    </div>
     <?=form_close();?>
    </div>
<input type="hidden" value="<?=$id;?>" id="CheckConfirmDates">
<!--
    <div class="other_details_body">
       <div class="closer"><a href="javascript:void(0);" class="closer_1">X</a></div>
        
    </div>
-->
   <script>
$("#dateofbirth").datepicker({
   dateFormat:"dd-mm-yy", 
   changeMonth: true,
   changeYear: true
});
$("#dateofAdd").datepicker({
   dateFormat:"dd-mm-yy", 
   changeMonth: true,
   changeYear: true
});
$(document).ready(function(){
    $("#state").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#class").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#batch").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#session").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#multiSubjects").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $(".drop-choose").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $(".showPicElement").change(function(){
       if($(this).prop("checked")){
           $(".ShowHideElement").show('slow');
       }else{
           $(".ShowHideElement").hide('slow');
       }
   });
});
</script>
 <style>
    .whatsapp_box_color{
    border-color: #25d366;
    border-width: 2px;
    background: #ece5dd;
    border-radius: 5px;
    }
    .whatsapp_text_color{
    color: #25d366;
    }
    .whatsapp_box_color:focus {
    border-color: rgb(37 212 116) !important;
    -webkit-box-shadow: 0 0 0 .2rem rgb(37 212 116 / 78%) !important;
    box-shadow: 0 0 0 .2rem rgb(37 212 116 / 78%) !important;
}
.checkbox-label {
	border: 1px solid #006dba;
	padding: 10px 0 10px 30px;
	display: block;
}
[type="checkbox"]:not(:checked),
[type="checkbox"]:checked {
 position:absolute;
 opacity:0;
 pointer-events:none
}
[type="checkbox"]+span:not(.lever) {
 position:relative;
 padding-left:35px;
 cursor:pointer;
 display:inline-block;
 height:25px;
 line-height:25px;
 font-size:1rem;
 -webkit-user-select:none;
 -moz-user-select:none;
 -ms-user-select:none;
 user-select:none
}
[type="checkbox"]+span:not(.lever):before,
[type="checkbox"]:not(.filled-in)+span:not(.lever):after {
 content:'';
 position:absolute;
 top:0;
 left:0;
 width:18px;
 height:18px;
 z-index:0;
 border:2px solid #006dba;
 border-radius:1px;
 margin-top:3px;
 -webkit-transition:.2s;
 transition:.2s
}
[type="checkbox"]:not(.filled-in)+span:not(.lever):after {
 border:0;
 -webkit-transform:scale(0);
 transform:scale(0)
}
[type="checkbox"]:checked+span:not(.lever):before {
 top:-4px;
 left:-5px;
 width:12px;
 height:22px;
 border-top:2px solid transparent;
 border-left:2px solid transparent;
 border-right:2px solid #26a69a;
 border-bottom:2px solid #26a69a;
 -webkit-transform:rotate(40deg);
 transform:rotate(40deg);
 -webkit-backface-visibility:hidden;
 backface-visibility:hidden;
 -webkit-transform-origin:100% 100%;
 transform-origin:100% 100%
}

[type="checkbox"]:indeterminate+span:not(.lever):before {
 top:-11px;
 left:-12px;
 width:10px;
 height:22px;
 border-top:none;
 border-left:none;
 border-right:2px solid #26a69a;
 border-bottom:none;
 -webkit-transform:rotate(90deg);
 transform:rotate(90deg);
 -webkit-backface-visibility:hidden;
 backface-visibility:hidden;
 -webkit-transform-origin:100% 100%;
 transform-origin:100% 100%
}
[type="checkbox"]:indeterminate:disabled+span:not(.lever):before {
 border-right:2px solid rgba(0,0,0,0.42);
 background-color:transparent
}
     #apagar {
	width: 140px;
	margin-bottom: 20px;
	box-shadow: 0 0 .25rem #ccc;
}
</style>   