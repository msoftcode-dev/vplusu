<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
        <?php if(isset($flash)){ echo $flash; }?>
<div class="row">
    <div class="col-md-12">
        <div class="card border-left-primary shadow mb-4 border-radius-0">
    <div class="card-header py-3">
       <?php $std = $this->db->get_where('students',['id'=>$id])->row();?>
       <?php $std_others = $this->db->get_where('std_other_details',['std_id'=>$id])->row();?>
        <h5 class="m-0 font-weight-bold text-success"><?=$std->student_name;?>'s Details </h5>
    </div>
      <div class="card-body">
       <div class="row">
           <div class="col-md-12">
               
           </div>
       </div>
        <div class="row">
           
            <div class="col-md-6">
                <div class="personal_details">
                    
                    <div class="other_dets">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                               <thead>
                                   <tr>
                                        <th colspan="2">Student's Personal Details</th>
                                    </tr>
                               </thead>
                                <tbody>
                                    <tr>
                                        <th>Student Picture</th>
                                        <td>
                                            <div class="image_cave">
                       <?php if($std_others->img==NULL){
                        $img = '';
                        }else{
                            $img = '<img src="images/'.$std_others->img.'" alt="">';
                        } ?>
                        <?=$img;?>
                    </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Student Name</th>
                                        <td><?=$std->student_name;?></td>
                                    </tr>
                                    <tr>
                                        <th>Roll No.</th>
                                        <td><?=$std->roll_no;?></td>
                                    </tr>
                                    <tr>
                                        <th>Father Name</th>
                                        <td><?=$std->father_name;?></td>
                                    </tr>
                                    <tr>
                                        <th>Contact No</th>
                                        <td><?=$std->mobile_no;?></td>
                                    </tr>
                                    <tr>
                                        <th>Aadhar No</th>
                                        <td><?=$std->aadhar_no;?></td>
                                    </tr>
                                    <tr>
                                        <?php $this->load->module('timedate'); ?>
                                        <?php $date = strtotime($std->admission_date);?>
                                        <?php  $date_admit = $this->timedate->get_nice_date($date,'mini');?>
                                        <th>Admission Date</th>
                                        <td><?=$date_admit;?></td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td><?=$std->address;?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
               <form action="" id="PromoteStudent" method="post">
                <div class="academic_details">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                        <th id="">Student's Academic Details</th>
                                        <th><label class="check_container pull-left" style="float:none;font-size: 14px;margin-bottom: 0;">
                                        <input type="checkbox" class="enableCheckBoxAndSubmitButton ">
                                     <span class="checkmark"></span> <i class="fas fa-fw fa-check text-danger"></i> For Enable Input Field.
                                    </label></th>
                                    </tr>
                            </thead>
                            <tbody id="printHere">
                                <tr>
                                   <?php $getCourse = $this->db->get_where('courses',['id'=>$std_others->course_id])->row()->course_name; ?>
                                    <th>Course <label class="check_container enableCheckbox" style="display:none">
                                        <input type="checkbox" id="Update_<?=substr(($getCourse),0,3);?>" class="CheckingCourse">
                                     <span class="checkmark"></span> 
                                    </label>   
                                    </th>
                                    <td id="Change_<?=substr(($getCourse),0,3);?>" class="CoursePrint" data-course="<?=$getCourse;?>">
                                       <?=$getCourse;?>
                                    </td>
                                </tr>
                                <tr>
                                   <?php $getYear = $this->db->get_where('course_year',['id'=>$std_others->year_id])->row()->years; ?>
                                    <th>Year <label class="check_container enableCheckbox" style="display:none">
                                        <input type="checkbox" id="Update_<?=substr(($getYear),0,3);?>" class="CheckingYear">
                                     <span class="checkmark"></span> 
                                    </label>   </th>
                                    <td id="Change_<?=substr(($getYear),0,3);?>" class="YearPrint" data-year="<?=$getYear;?>"><?=$getYear;?></td>
                                </tr>
                                <tr>
                                   <?php $getSem = $this->db->get_where('semesters',['id'=>$std_others->sem_id])->row()->sem_name; ?>
                                    <th>Semester <label class="check_container enableCheckbox" style="display:none">
                                        <input type="checkbox" id="Update_<?=substr(($getSem),0,3);?>" class="CheckingSem">
                                     <span class="checkmark"></span> 
                                    </label></th>
                                    <td id="Change_<?=substr(($getSem),0,3);?>" class="SemPrint" data-sem="<?=$getSem;?>"><?=$getSem;?></td>
                                </tr>
                                <tr>
                                   <?php $getSess = $this->db->get_where('sess_ion',['id'=>$std_others->session_id])->row()->sess_year; ?>
                                    <th>Session <label class="check_container enableCheckbox" style="display:none">
                                        <input type="checkbox" id="Update_<?=substr(($getSess),0,3);?>" class="CheckingSession">
                                     <span class="checkmark"></span> 
                                    </label></th>
                                    
                                    <td id="Change_<?=substr(($getSess),0,3);?>" class="SessionPrint" data-sess="<?=$getSess;?>"><?=$getSess;?></td>
                                </tr>
                                <tr>
                                    <?php $subjects = $this->db->get_where('subject',['sub_course_id'=>$std_others->course_id]); 
                                    $subject_id = unserialize($std_others->subject_id);
                                    ?>
                                    <th>Subjects <label class="check_container enableCheckbox" style="display:none">
                                        <input type="checkbox" class="CheckingSubjects">
                                     <span class="checkmark"></span> 
                                    </label></th>
                                   
                                    <td class="SubjectPrint" data-subject="<?php foreach($subjects->result() as $key=>$subs){
                                         if(in_array($subs->id, $subject_id)){ echo $subs->subject_name."<br>"; } 
                                        } ?>">
                                        <?php foreach($subjects->result() as $key=>$subs){
                                         if(in_array($subs->id, $subject_id)){ echo $subs->subject_name."<br>"; } 
                                        } ?>
                                    </td>
                                </tr>
                                <tr id="transferRow" style="display:none">
                                    <th>Promote <font class='text-danger'><?=$std->student_name;?></font></th>
                                    <td><button type="submit" name="submit" id="SubmitForPromote" value="checkSubmitisOk" class="pull-right btn btn-danger btn-fill btn-wd">Promote</button>
                                        <div class="clearfix"></div></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <input type="hidden" value="<?=$id;?>" id="stdID" name="std_id">
                </form>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
</div>
<input type="hidden" value="<?=$id;?>" id="stdID">
<!-------------Year Php Data Filed-------->
<div class="ShowYearViaData" data-yeara='<select name="year_id" id="YearId" class="form-control" required><option value="">Please Select Course Name</option><?php $getYears = $this->db->get("course_year"); foreach($getYears->result() as $key => $years):?><option value="<?=$years->id;?>" <?php if($years->id==$std_others->year_id){ echo 'selected="selected"';} ?>><?=$years->years;?></option><?php endforeach;?></select>'></div>
<!-------------Year Php Data Filed-------->
<!-------------Course Php Data Filed-------->
<div class="ShowCourseViaData" data-coursa='<select name="course_id" id="CourseId" class="form-control " required><option value="">Please Select Course Name</option><?php $getCourses = $this->db->get_where("courses",["p_course_id !="=>0]); foreach($getCourses->result() as $key => $courses):?><option value="<?=$courses->id;?>" <?php if($courses->id==$std_others->course_id){ echo 'selected="selected"';} ?> > <?=$courses->course_name;?></option><?php endforeach;?></select>'></div>
<!-------------Course Php Data Filed-------->
<!-------------Semester Php Data Filed-------->
<?php $sem_ids = $this->db->get_where("course_year",["id"=>$std_others->year_id])->row()->sem_id; 
$sql = "SELECT * FROM semesters WHERE FIND_IN_SET(`id`, '$sem_ids')"; $sem = $this->db->query($sql);  ?>
<div class="ShowSemViaData" data-semester='<select name="sem_id" id="SemId" class="form-control" required><option value="">Please Select Semester</option><?php foreach($sem->result() as $key => $sems): ?> <option value="<?=$sems->id;?>" <?php if($sems->id==$std_others->sem_id){ echo 'selected="selected"';} ?> > <?=$sems->sem_name;?></option> <?php endforeach;?></select>' ></div>
<!-------------Semester Php Data Filed-------->
<!-------------Session Year Php Data Filed-------->
<?php   $this->db->order_by('id','DESC');
    $sess = $this->db->get('sess_ion'); ?>
<div class="ShowSessionViaData" data-session='<select name="session_id" id="sessionID" class="form-control" required><option value="">Please Select Session Year</option><?php if($sess->num_rows()>0){ foreach($sess->result() as $key => $session):?><option value="<?=$session->id;?>" <?php if($session->id==$std_others->session_id){ echo 'selected="selected"';} ?> ><?=$session->sess_year;?></option><?php endforeach; }?></select>'></div>
<!-------------Session Year Php Data Filed-------->
<!-------------Subjects Php Data Filed-------->

<div class="ShowSubjectsViaData" data-subjects='<?php 
if($subjects->num_rows()>0){
foreach($subjects->result() as $key => $subs): ?>
<div class="custom-control custom-checkbox">
<input id="customCheck<?=$subs->id;?>" type="checkbox" class="custom-control-input" name="subject_id[]" id="SubjectIds" value="<?=$subs->id;?>"
<?php if(in_array($subs->id, $subject_id)){ echo "checked"; } ?>
>
<label class="custom-control-label" for="customCheck<?=$subs->id;?>"><?=$subs->subject_name;?></label>
</div>
<?php endforeach; }
?>'></div>
<!-------------Subjects Php Data Filed-------->
<!--New Moada Style-->
<div class="modal fade animated flipInX" id="myPromoteModal" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content border-radius-0  border-left-success">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body" id="promoteModal">
           <div class="context">
               <div class="row">
                   <div class="col-sm-2">
                       <img src="img/smiley.gif" alt="">
                   </div>
                   <div class="col-sm-10">
                       <h5 class="textPrint"></h5>
                   </div>
               </div>
           </div>
        </div>
      </div>
    </div>
  </div>
<!--New Moada Style-->
<script>
    
$(document).ready(function(){
    $("#PromoteStudent").submit(function(e){
        e.preventDefault();
        var course_ID = $("#CourseId").val();
        var stdID = $("#stdID").val();
        var yearID = $("#YearId").val();
        var semID = $("#SemId").val();
        var sessionID = $("#sessionID").val();
        var subjectID = $('input[name="subject_id[]"]').map(function () {return this.value; }).get();
        var data = $(this).serializeArray();
        $.ajax({
            method:"POST",
            url:"student/promoteStudentsViaAjax",
            data:data,
            beforeSend:function(){
            $(".spinner").fadeIn('slow');
            },
            success:function(data){
                if(data=="Well done, Student data update successfully"){
                    $("#myPromoteModal").modal("show");
                    $(".textPrint").html(data);
                     setTimeout(function(){
                               location.reload(); 
                          }, 1000); 
                }else if(data=="Well done, Student Promoted successfully"){
                    $("#myPromoteModal").modal("show");
                    $(".textPrint").html(data);
                     setTimeout(function(){
                               location.reload(); 
                          }, 1000); 
                }else{
                     $("#myPromoteModal").modal("show");
                    $(".textPrint").html(data);
                     setTimeout(function(){
                               location.reload(); 
                          }, 1000); 
                }
                $(".spinner").fadeOut('slow');
            }
            
        });
        
    })
})
    
</script>
