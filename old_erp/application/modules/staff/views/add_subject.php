<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
    <?php if(isset($flash)) { echo $flash; } ?>
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-success shadow h-100">
    <div class="card-header">
            <h4 class="m-0 font-weight-bold text-success"><?=$heading ?></h4>
            <p class="text-warning margin-0">add course vise subject</p>
             <div class="clearfix"></div>
        </div>	
   <?=form_open("course/create_subject/{$id}");?>  
        <div class="card-body">
        <div class="">                
   <fieldset>
 <p style="" class="text-danger">Please, fill all column for add a new subject.</p>                     
                         <div class="col-md-4">
                          <div class="form-group">
							  <label for="Weight_Class">Parent Course </label>
							  <div class="controls">
								<?php
                                  $extra_data = ['class'=>'form-control form-control-select','required'=>'required','id'=>'holdSubCourse'];
                                  echo form_dropdown('main_course_id', $options, $main_course_id, $extra_data);
                                  ?>
							  </div>
							</div> 
							</div>
							
                            <div class="col-md-4">
                             <div class="form-group">
                              <label for="Title">Course Name <i style="color:red">*</i></label>
                              <div class="controls">
                                <?php
                                  if(is_numeric($id)){ 
                                   $sub_terms = $this->db->get_where('subject',['id'=>$id]);
                                   $sub_courses_id =   $sub_terms->row()->main_course_id;
                                  $sub_ids = $sub_terms->row()->sub_course_id;
                                  $this->load->module('course');
                                  $course_names = $this->course->get_where_custom('p_course_id',$sub_courses_id); ?>
                                  <select name="sub_course_id" id="changeParentCourse" class="form-control form-control-select" required>
                                 <option value="">----Please Select Sub Course----</option>
                                 <?php foreach($course_names->result() as $key => $vals): ?>
                                  <option value="<?=$vals->id;?>"
                                  <?php if($sub_ids == $vals->id){ echo 'selected="selected"';} ?>
                                  ><?=$vals->course_name;?></option>
                                 <?php endforeach;?>
                             </select>
                                  <?php } else{  ?>
                             <select name="sub_course_id" id="changeParentCourse" class="form-control form-control-select" required>
                                 <option value="">----Please Select Sub Course----</option>
                             </select>
                             <?php } ?>
                              </div>
                            </div>
                             </div>
                              <div class="col-md-4">
                                    <div class="form-group">
                                    <label for="Title">Subject Name <i style="color:red">*</i></label>
                                    <div class="controls">
                                    <input type="text" class="form-control form-control-user" id="Title" name="subject_name" value="<?=$subject_name;?>" placeholder="Subject Name" required>
                                    </div>
                                    </div>
                                </div>
                                 <div class="col-md-12">
                                  <div class="form-group">
                                  <button type="submit" class="btn btn-success" name="submit" value="Submit"><?=$save_btn; ?></button>
                                  <a href="course/view_subject"><button type="button" class="btn btn-default">Cancel</button></a>
                                </div>
                                 </div>
  </fieldset>
  </div>
</div><!-- Info Tab End---->
<?=form_close();?>
  </div>
</div>
</div>
</div>
<script>
$(document).ready(function(){
   $("#holdSubCourse").change(function(){
       var course_id = $(this).val();
       var data = {'course_id':course_id};
            $.ajax({
                method:"POST",
                url:"course/getSubCourseViaAjax",
                data:data,
                success:function(data){
                   $("#changeParentCourse").html(data); 
                }
            })
   });
});
</script>






















