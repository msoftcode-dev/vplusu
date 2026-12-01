<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>

<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 text-danger"><?=$heading;?></h4>
    </div>
      <div class="card-body">
       <div class="statics_att">
       <?=form_open('',['id'=>'staticsAttendanceMonthly']);?>
               <!-- <form id="staticsAttendanceMonthly"> -->
            <div class="row">
                <div class="col-md-4">
                   <div class="form-group">
                   <label for="">Select Student Roll No</label>
                       <select name="std_id" id="studentId" class="form-control form-control-select">
                           <option value="">Roll No</option>
                           <?php $student = $this->db->get_where('admission',['status'=>1]); foreach($student->result() as $key => $students): ?>
                           <option value="<?=$students->id;?>"> <?=$students->roll_no;?></option>
                           <?php endforeach;?>
                       </select>
                   </div>
                </div>
                 <div class="col-md-4">
                      <div class="form-group">
                      <label for="">Start Date</label>
                       <input type="text" name="start_date" class="form-control form-control-user" placeholder="Attendance date Start" id="start_date" required>
                      </div>
                   </div>
                   <div class="col-md-4">
                       <div class="form-group">
                       <label for="">End Date</label>
                       <input type="text" name="end_date" class="form-control form-control-user" placeholder="Attendance date End" id="end_date" required>
                       </div>
                   </div>
            </div>
                  <div class="row">
                      
                   <div class="col-md-4">
                      <div class="form-group">
                      <label for="">Select Class</label>
                       <select name="class_id" id="CourseId" class="form-control form-control-select" required>
                           <option value="">Class Name</option>
                           <?php $class_name = $this->db->get_where('class_name',['status'=>1]); 
                           foreach($class_name->result() as $key => $classes): ?>
                           <option value="<?=$classes->id;?>"> <?=$classes->class_name;?></option>
                           <?php endforeach;?>
                       </select>
                      </div>
                   </div>
                   <div class="col-md-4">
                       <div class="form-group">
                                   <label for="YearId">Batch Name</label>
                                   <select name="batch_id" id="YearId" class="form-control form-control-select">
                                       <option value="">Please Batch Name</option>
                                       <?php $batch_name = $this->db->get('batch_name'); 
                                       foreach($batch_name->result() as $key => $batch): ?>
                                       <option value="<?=$batch->id;?>" > <?=$batch->batch_name;?></option>
                                       <?php endforeach;?>
                                   </select>
                               </div>
                   </div>
                   <div class="col-md-4">
                          <div class="form-group">
                              <label for="">Choose Subject</label>
                              <select name="subject_id" id="subjectID" class="form-control form-control-select">
                                      <option value="">Please Choose Subject</option>
                                      <?php 
                                                  
                                      $subjects = $this->db->get_where('subject',['status'=>1]);
                                      if($subjects->num_rows()>0){
                                      foreach($subjects->result() as $key => $subject):?>
                                      <option value="<?=$subject->id;?>"><?=$subject->subject_name;?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-md-4">
                          <div class="form-group">
                              <label for="">Teacher's Period/Bell</label>
                              <select name="bell_id" id="bellID" class="form-control form-control-select">
                                      <option value="">Please Choose Bell/Period</option>
                                      <?php
                                      $bell = $this->db->get('erp_bells');
                                      if($bell->num_rows()>0){
                                      foreach($bell->result() as $key => $bells):?>
                                      <option value="<?=$bells->id;?>" ><?=$bells->bell_name ." (".str_replace(',',' to ',$bells->bell_timing).")";?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>
                      <div class="col-md-4">
                          <div class="form-group">
                              <label for="staffID">Choose Teacher</label>
                              <select name="staff_id" id="staffID" class="form-control form-control-select" required>
                                      <option value="">Choose Teacher</option>
                                      <?php 
                                      $staff = $this->db->get_where('erp_staff',['status'=>1]);
                                      if($staff->num_rows()>0){
                                      foreach($staff->result() as $key => $teacher):?>
                                      <option value="<?=$teacher->id;?>" ><?=$teacher->staff_name;?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>                      
                   <div class="col-md-4">
                           <div class="form-group">
                                  <label for="sessionID">Session Year</label>
                                  <select name="session_id" id="sessionID" class="form-control form-control-select">
                                      <option value="">Please Select Session Year</option>
                                      <?php 
                                        $this->db->order_by('id','DESC');
                                        $sess = $this->db->get('sessions');
                                      if($sess->num_rows()>0){
                                      foreach($sess->result() as $key => $session):
                                      ?>
                                      <option value="<?=$session->id;?>" ><?=$session->sess_year;?></option>
                                      <?php endforeach; }?>
                                  </select>
                              </div>
                      </div>
                      <div class="col-md-4">
                          <div class="form-group">
                              <label for="">Show Report</label>
                              <button type="submit" value="Submit" class="btn btn-info" style="display:block"> Show Statics</button>
                          </div>
                      </div>
                  </div>
               </form>
       </div>
       <div id="print_statics">
    
       
</div>
    </div>
</div>
</div>
<audio id="audioPlay" loop>
  <source src="audio/time.wav" type="audio/wav">
  <source src="audio/time.mp3" type="audio/mpeg">
</audio>
<script>
$(document).ready(function(){
      $("#start_date").datepicker({
          dateFormat:"dd-mm-yy"
      });
    $("#end_date").datepicker({
          dateFormat:"dd-mm-yy"
      });
    $("#studentId").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#CourseId").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#YearId").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#subjectID").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10, allow_single_deselect: true});
    $("#bellID").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#staticsAttendanceMonthly").submit(function(e){
       e.preventDefault();
        var form_data = $(this).serializeArray();
        $.ajax({
            method:"POST",
            url:"attendance/StatAttendancemonthly",
            data:form_data,
            dataType:'json',
            beforeSend:function(){
                $(".spinner").fadeIn('slow');
            },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                $(".spinner").fadeOut('slow');
                if(data.msg=="No Attendance Found related this search"){
                    $("#print_statics").html(data.msg);
                }else{
                    $("#print_statics").html(data.popup);
                }
            }
        })
    });
});
   
</script>