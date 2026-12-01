<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>

<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 text-danger">Daily Attendance Report</h4>
    </div>
      <div class="card-body">
       <div class="statics_att">
           
               <!-- <form id="staticsAttendance"> -->
                   <?=form_open('',['id'=>'staticsAttendance']);?>
                  <div class="row">
                       <div class="col-md-3">
                       <label for="">Attendance Date</label>
                       <input type="text" name="att_date" class="form-control form-control-user" placeholder="Attendance date" id="att_date" required>
                   </div>
                   <div class="col-md-3">
                      <label for="">Choose Class</label>
                       <select name="class_id" id="CourseId" class="form-control form-control-select" required>
                           <option value="">Choose Class</option>
                           <?php $class_name = $this->db->get_where('class_name',['status'=>1]); foreach($class_name->result() as $key => $classes): ?>
                           <option value="<?=$classes->id;?>"> <?=$classes->class_name;?></option>
                           <?php endforeach;?>
                       </select>
                   </div>
                   <div class="col-md-3">
                       <div class="form-group">
                                   <label for="YearId">Choose Batch</label>
                                   <select name="batch_id" id="YearId" class="form-control form-control-select" required>
                                       <option value="">Choose Batch</option>
                                       <?php $batch = $this->db->get('batch_name'); 
                                       foreach($batch->result() as $key => $batch_name): ?>
                                       <option value="<?=$batch_name->id;?>" > <?=$batch_name->batch_name;?></option>
                                       <?php endforeach;?>
                                   </select>
                               </div>
                   </div>
                   <div class="col-md-3">
                          <div class="form-group">
                              <label for="">Choose Subject</label>
                              <select name="subject_id" id="subjectID" class="form-control form-control-select">
                                      <option value="">Please Choose Subject</option>
                                      <?php
                                                  $this->db->order_by('subject_name');
                                      $subjects = $this->db->get_where('subject',['status'=>1]);
                                      if($subjects->num_rows()>0){
                                      foreach($subjects->result() as $key => $subject):?>
                                      <option value="<?=$subject->id;?>" ><?=$subject->subject_name;?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-md-3">
                           <div class="form-group">
                                  <label for="sessionID">Session Year</label>
                                  <select name="session_id" id="sessionID" class="form-control form-control-select">
                                      <option value="">Please Select Session Year</option>
                                      <?php 
                                        $this->db->order_by('id','DESC');
                                        $sess = $this->db->get_where('sessions',['status'=>1]);
                                      if($sess->num_rows()>0){
                                      foreach($sess->result() as $key => $session):
                                      ?>
                                      <option value="<?=$session->id;?>" ><?=$session->sess_year;?></option>
                                      <?php endforeach; }?>
                                  </select>
                              </div>
                      </div>
                      
                      <div class="col-md-3">
                          <div class="form-group">
                              <label for="">Teacher's Periods/Lectures</label>
                              <select name="bell_id" id="bellID" class="form-control form-control-select">
                                      <option value="">Please Choose Period/Bell</option>
                                      <?php 
                                      $bell = $this->db->get('erp_bells');
                                      if($bell->num_rows()>0){
                                      foreach($bell->result() as $key => $bells):?>
                                      <option value="<?=$bells->id;?>" ><?=$bells->bell_name ." (".str_replace(',',' to ',$bells->bell_timing).")";?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>
                      <div class="col-md-3">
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
                      <div class="col-md-3">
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

<script>
$(document).ready(function(){
      $("#att_date").datepicker({
          dateFormat:"dd-mm-yy"
      });
    $("#CourseId").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#YearId").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#subjectID").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#bellID").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#staffID").chosen({no_results_text: "Oops, nothing match!", max_shown_results:10});
    $("#staticsAttendance").submit(function(e){
       e.preventDefault();
        var form_data = $(this).serializeArray();
        $.ajax({
            method:"POST",
            url:"attendance/StatAttendance",
            data:form_data,
            dataType:'json',
            beforeSend:function(){
                $(".spinner").fadeIn('slow');
            },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                $(".spinner").fadeOut('slow');
                if(data.msg=="No Attendance Found related search"){
                    $("#print_statics").html(data.msg);
                }else{
                    $("#print_statics").html(data.popup);
                }
            }
        })
    });
});
   
</script>