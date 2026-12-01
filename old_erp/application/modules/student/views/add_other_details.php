<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){ echo $flash; }?>
  <?=form_open("student/OtherDetails/{$id}",['id'=>'submitViaAjax']);?>
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card border-left-info shadow h-100 border-radius-0">
                <div class="card-header">
                    <h4 class="title margin-0 text-danger"><?=$heading;?></h4>
                </div>
                <div class="card-body">
                   <div class="row">
                           <div class="col-md-12">
                               <div class="card-title">
                               <h6 class="margin-0 text-danger card-header border-radius-0">Academic Details</h6>
                           </div>
                           </div>
                       </div>
                       
                         <?php
                        $check_id = $this->db->get_where('std_other_details',['std_id'=>$id]);
                        if($check_id->num_rows()>0){
                            $img = $img;
                            $course_id = $course_id;
                            $year_id = $year_id;
                            $sem_id = $sem_id;
                            $subject_id = $subject_id;
                            $session_id = $session_id;
                        }else{
                            $img= "";
                            $course_id = "";
                            $year_id = "";
                            $sem_id = "";
                            $subject_id ="";
                            $session_id = "";
                        }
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
                        <div class="col-md-4">
                        <div class="checkForShowImage">
                        <div class="form-group">
                        <div class="custom-control custom-checkbox">
                        <input id="customCheckCourse" class="custom-control-input showPicElement" type="checkbox" <?=$check;?> >
                        <label class="custom-control-label" for="customCheckCourse"> Upload Student Picture ? <i class="fas fa-fw fa-check text-danger"></i> here !</label>
                         </div>
                        </div>
                        </div>
                        <div class="ShowHideElement" style="display:<?=$display;?>">
                        <p>Student Image</p>
                          
                        <a id="ModalTab" ><img src="<?php if($img_val==NULL){echo "img/placeholder.jpg";}else{ echo $image2;}?>" alt="" id="prev_img" class="placeholder"></a>
                        <br>
                        <a class="btn btn-danger text-white sl hider-tab" id="apagar">Remove Picture</a>
                        <input type="hidden" value="<?=$img_val;?>" class="form-control" id="img_name" name="img">
                    </div>
                        </div>
                    </div>
                       <div class="row">
                           <div class="col-md-4">
                               <div class="form-group">
                                   <label for="CourseId">Course Name</label>
                                   <select name="course_id" id="CourseId" class="form-control form-control-select" required>
                                       <option value="">Please Select Course Name</option>
                                       <?php $course = $this->db->get_where('courses',['p_course_id !='=>0, 'status'=>1]); foreach($course->result() as $key => $courses): ?>
                                       <option value="<?=$courses->id;?>" <?php if($courses->id==$course_id){ echo 'selected="selected"';} ?> > <?=$courses->course_name;?></option>
                                       <?php endforeach;?>
                                   </select>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="form-group">
                                   <label for="YearId">Course Year</label>
                                   <select name="year_id" id="YearId" class="form-control form-control-select" required>
                                       <option value="">Please Select Course Year</option>
                                       <?php $years = $this->db->get('course_year'); 
                                       foreach($years->result() as $key => $year): ?>
                                       <option value="<?=$year->id;?>" <?php if($year->id==$year_id){ echo 'selected="selected"';} ?> > <?=$year->years;?></option>
                                       <?php endforeach;?>
                                   </select>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="form-group">
                                   <label for="SemId">Semesters</label>
                                   <?php if($sem_id==""){ ?>
                                   <select name="sem_id" id="SemId" class="form-control form-control-select" required>
                                        <option value="">Please Select Semester</option>
                                   </select>
                                   <?php } else{ ?>
                                   <select name="sem_id" id="SemId" class="form-control form-control-select" required>
                                        <option value="">Please Select Semester</option>
                                        <?php $sem_ids = $this->db->get_where('course_year',['id'=>$year_id])->row()->sem_id; 
                                       $sql = "SELECT * FROM semesters WHERE FIND_IN_SET(`id`, '$sem_ids')";
                                       ?>
                                        <?php $sem = $this->db->query($sql); 
                                       foreach($sem->result() as $key => $sems): ?>
                                       <option value="<?=$sems->id;?>" <?php if($sems->id==$sem_id){ echo 'selected="selected"';} ?> > <?=$sems->sem_name;?></option>
                                       <?php endforeach;?>
                                   </select>
                                   <?php } ?>
                               </div>
                           </div>
                       </div>
                       <div class="row">
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label for="sessionID">Session Year</label>
                                  <select name="session_id" id="sessionID" class="form-control form-control-select" required>
                                      <option value="">Please Select Session Year</option>
                                      <?php 
                                                $this->db->order_by('id','DESC');
                                        $sess = $this->db->get('sess_ion');
                                      if($sess->num_rows()>0){
                                      foreach($sess->result() as $key => $session):
                                      ?>
                                      <option value="<?=$session->id;?>" <?php if($session->id==$session_id){ echo 'selected="selected"';} ?> ><?=$session->sess_year;?></option>
                                      <?php endforeach; }?>
                                  </select>
                              </div>
                          </div>
                           <div class="col-md-6">
                               <div class="form-group">
                                   <div class="printChecksSubjects">
                                       <?php if($subject_id==TRUE){ ?>
                                        <?php $subjects = $this->db->get_where('subject',['sub_course_id'=>$course_id]);
                                       if($subjects->num_rows()>0){
                                        echo '<label for="SubjectIds">Subject Course Wise</label>';
                                        foreach($subjects->result() as $key => $subs): ?>
                                        <div class="custom-control custom-checkbox">
                            <input id="customCheck<?=$subs->id;?>" type="checkbox" class="custom-control-input" name="subject_id[]" id="SubjectIds" value="<?=$subs->id;?>"
                               <?php if(in_array($subs->id, $subject_id)){ echo "checked"; } ?>
                               >
                                <label class="custom-control-label" for="customCheck<?=$subs->id;?>"><?=$subs->subject_name;?></label>
                             </div>
                                       <?php endforeach; } ?>
                                        <?php }else{ ?>
                                        <?php $subjects = $this->db->get_where('subject',['sub_course_id'=>$course_id]);
                                       if($subjects->num_rows()>0){
                                        echo '<label for="SubjectIds">Subject Course Wise</label>';
                                        foreach($subjects->result() as $key => $subs): ?>
                                          <div class="custom-control custom-checkbox">
                            <input id="customCheck<?=$subs->id;?>" type="checkbox" class="custom-control-input" name="subject_id[]" id="SubjectIds" value="<?=$subs->id;?>"
                               >
                                <label class="custom-control-label" for="customCheck<?=$subs->id;?>"><?=$subs->subject_name;?></label>
                             </div>
                                       <?php endforeach; } ?>
<?php } ?>
                                   </div>
                               </div>
                               <div class="views_a"></div>
                           </div>
                       </div>
                        <div class="text-center">
                           <br>
                            <button type="submit" name="submit" value="Other Details" class="btn btn-success btn-fill btn-wd" ><?=$save_btn;?></button>
                            
                        </div>
                        <br>
                        <div class="clearfix "></div>
                         
                          
                </div>
            </div>
        </div>
    </div>
     <?=form_close();?>
    </div>
    <script>
$(document).ready(function(){
   $(".showPicElement").change(function(){
       if($(this).prop("checked")){
           $(".ShowHideElement").show('slow');
       }else{
           $(".ShowHideElement").hide('slow');
       }
   });
$("#YearId").change(function(){
    var yearId = $(this).val();
    $.ajax({
       method:"POST",
        url:"student/getSemViaAjax",
        data:"year_id="+yearId,
        beforeSend:function(){
            $(".spinner").fadeIn('slow');
        },
        success:function(data){
            $("#SemId").html(data);
            $(".spinner").fadeOut('slow');
        }
    });
});
    $("#CourseId").change(function(){
        var courseId = $(this).val();
    $.ajax({
       method:"POST",
        url:"student/getSubjectViaAjax",
        data:"course_id="+courseId,
        beforeSend:function(){
            $(".spinner").fadeIn('slow');
        },
        success:function(data){
            $(".printChecksSubjects").html(data);
            $(".spinner").fadeOut('slow');
        }
    }); 
    });
//    $("#submitViaAjax").submit(function(e){
//        e.preventDefault();
//        var data = $(this).serializeArray();
//        $.ajax({
//            method:"POST",
//            url:"student/OtherSet",
//            data:data,
//            success:function(data){
//                
//            }
//        })
//    })
});
</script>