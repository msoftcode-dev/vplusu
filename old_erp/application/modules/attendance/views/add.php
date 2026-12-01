<?= Modules::run('breadcrumb/breadCrumb'); date_default_timezone_set("Asia/Kolkata"); ?>
<div class="container-fluid" id="attendanceLayout">
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-primary shadow h-100">
    <div class="card-header">
            <h4 class="m-0 font-weight-bold text-success">Take Attendance</h4>
             <div class="clearfix"></div>
        </div>	 
           <div class="card-body">
           <div class="take_att">
               <?=form_open('',['id'=>'getAttendance']);?>
               <!-- <form id="getAttendance"> -->
                  <div class="row">
                       <!-- <div class="col-md-3">
                       <label for="">Attendance Date</label>
                       <input type="text" name="att_date" class="form-control form-control-user" placeholder="Attendance date" id="att_date" required>
                   </div> -->
                   <input type="hidden" name="att_date" value="<?=date('Y\-m\-d');?>">
                   <div class="col-md-3">
                      <div class="form-group">
                      <label for="">Select Class</label>
                       <select name="class_id" class="form-control form-control-select" required>
                           <option value="">Class Name</option>
                           <?php $user_id = $this->session->userdata('id');
                                $staff_id = $this->db->get_where('erp_admin',['status'=>1,'id'=>$user_id])->row()->linked_teacher_id;
                                    $serial_sub = $this->db->get_where('erp_staff',['id'=>$staff_id,'status'=>1])->row()->classes;
                                    $unserial_sub = unserialize($serial_sub);
                                                $this->db->where_in('id', $unserial_sub);
                                    $classname = $this->db->get('class_name');
                                    if($classname->num_rows()>0){
                                    foreach($classname->result() as $key => $class):?>
                                    <option value="<?php if(in_array($class->id, $unserial_sub)){echo $class->id;};?>" ><?php if(in_array($class->id, $unserial_sub)){echo $class->class_name;};?></option>
                            <?php endforeach; }?>
                       </select>
                      </div>
                   </div>
                   <div class="col-md-4" style="display:none">
                      <div class="form-group">
                      <label for="">Select Course Name</label>
                       <select name="course_id" id="CourseId" class="form-control form-control-select">
                           <option value="">Courses Name</option>
                           <?php $course = $this->db->get_where('courses',['status'=>1]); 
                           foreach($course->result() as $key => $courses): ?>
                           <option value="<?=$courses->id;?>"> <?=$courses->course_name;?></option>
                           <?php endforeach;?>
                       </select>
                      </div>
                   </div>
                   <div class="col-md-3">
                       <div class="form-group">
                                   <label for="BatchId">Batch</label>
                                   <select name="batch_id" id="BatchId" class="form-control form-control-select" required>
                                       <option value="">Please Select Batch</option>
                                       <?php $user_id = $this->session->userdata('id');
                                            $staff_id = $this->db->get_where('erp_admin',['status'=>1,'id'=>$user_id])->row()->linked_teacher_id;
                                                $serial_sub = $this->db->get_where('erp_staff',['id'=>$staff_id,'status'=>1])->row()->batch_names;
                                                $unserial_sub = unserialize($serial_sub);
                                                            $this->db->where_in('id', $unserial_sub);
                                                $batch_name = $this->db->get('batch_name');
                                                if($batch_name->num_rows()>0){
                                                foreach($batch_name->result() as $key => $batch):?>
                                                <option value="<?php if(in_array($batch->id, $unserial_sub)){echo $batch->id;};?>" ><?php if(in_array($batch->id, $unserial_sub)){echo $batch->batch_name;};?></option>
                                        <?php endforeach; }?>
                                   </select>
                               </div>
                   </div>
                   <div class="col-md-3">
                          <div class="form-group">
                              <label for="">Choose Subject</label>
                              <select name="subject_id" id="subjectID" class="form-control form-control-select" required>
                                      <option value="">Please Choose Subject</option>
                                      <?php $user_id = $this->session->userdata('id');
                                  $staff_id = $this->db->get_where('erp_admin',['status'=>1,'id'=>$user_id])->row()->linked_teacher_id;
                                        $serial_sub = $this->db->get_where('erp_staff',['id'=>$staff_id,'status'=>1])->row()->subjects;
                                      $unserial_sub = unserialize($serial_sub);
                                                  $this->db->where_in('id', $unserial_sub);
                                      $subjects = $this->db->get('subject');
                                      if($subjects->num_rows()>0){
                                      foreach($subjects->result() as $key => $subject):?>
                                      <option value="<?php if(in_array($subject->id, $unserial_sub)){echo $subject->id;};?>" ><?php if(in_array($subject->id, $unserial_sub)){echo $subject->subject_name;};?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>
                      <div class="col-md-3">
                          <div class="form-group">
                              <label for="">Period/Lecture</label>
                              <select name="bell_id" id="bellID" class="form-control form-control-select" required>
                                      <option value="">Please Choose Lecture/Period</option>
                                      <?php $user_id = $this->session->userdata('id');
                                  $staff_id = $this->db->get_where('erp_admin',['status'=>1,'id'=>$user_id])->row()->linked_teacher_id;
                                        $serial_bell = $this->db->get_where('erp_staff',['id'=>$staff_id,'status'=>1])->row()->periods;
                                      $unserial_bell = unserialize($serial_bell);
                                              $this->db->where_in('id', $unserial_bell);
                                      $bell = $this->db->get('erp_bells');
                                      if($bell->num_rows()>0){
                                      foreach($bell->result() as $key => $bells):?>
                                      <option value="<?php if(in_array($bells->id, $unserial_bell)){echo $bells->id;};?>" ><?php if(in_array($bells->id, $unserial_bell)){echo $bells->bell_name ." (".str_replace(',',' to ',$bells->bell_timing).")";};?></option>
                                      <?php endforeach; }?>
                                  </select>
                          </div>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-md-3">
                            <div class="form-group">
                                <label>Select Session Year</label>
                                <?php
                                $extra_data = ['class'=>'form-control sess_year form-control-select','required'=>'required'];
                                echo form_dropdown('session_id', $session_y, "", $extra_data);
                                ?>
                            </div>
                      </div>
                      <div class="col-md-3">
                          <div class="form-group">
                              <label for="">Take Attendance</label>
                              <button type="submit" value="Submit" class="btn btn-success" style="display:block"> Control Attendance</button>
                          </div>
                      </div>
                  </div>
               </form>
           </div>
           <div class="printview">
               
           </div>
           </div>
     </div>
</div>
    </div>
</div>
<script>
$(document).ready(function(){
   $("#getAttendance").submit(function(e){
       e.preventDefault();
       var form_data = $(this).serializeArray();
     $.ajax({
        method:"POST",
         url:"attendance/previewDetails",
         data:form_data,
         dataType:'json',
         beforeSend:function(){
            $("#beforeSend").attr('src','img/attendance.gif');
             $(".spinner").fadeIn('slow');
         },
         success:function(data){             
            $(".spinner").fadeOut('slow');
            $('input[name=csrf_token]').val(data.token);
            $(".printview").html(data.popup);
         }
     });
   });
});
</script>
<script>
$(document).ready(function(){
      $("#att_date").datepicker({
          dateFormat:"dd-mm-yy"
      });   
});
</script>
 