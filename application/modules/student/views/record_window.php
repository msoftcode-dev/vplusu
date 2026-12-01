<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
        <?php if(isset($flash)){ echo $flash; }?>
<div class="row">
    <div class="col-md-12">
        <div class="card border-left-primary shadow mb-4 border-radius-0">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-success">Hey ! you want to see student's record </h5>
    </div>
    
      <div class="card-body">
       <form action="" method="post" id="getRollNo">
       <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
      <div class="row">
          <div class="col-md-12">
              <button class="btn btn-success pull-right" type="submit" ><i class="fas fa-fw fa-filter"></i></button>
          </div>
      </div>
      <div class="row">
          <div class="col-md-6">
              <div class="form-group forChangeLabelPos">
                  <label for="RollNo" id="ChangeLabelPos">Select Roll No.</label>
                  <input type="text" name="roll_no" placeholder="Student Roll No" class="form-control form-control-user" id="search-box" autocomplete="off">
                  <input type="hidden" name="std_id" id="getStdId">
                  <div class="row">
                      <div class="col-md-6">
                      <div class="list-group" id="suggesstion-box">
                  </div>
                  </div>
                  </div>
              </div>
          </div>
          <div class="col-md-6">
              <div class="form-group">
                  <label for="CourseName"> Select Course</label>
                  <select name="course_id" id="CourseId" class="form-control form-control-select drop-box" >
                   <option value="">Please Select Course Name</option>
                   <?php $course = $this->db->get_where('courses'); foreach($course->result() as $key => $courses): ?>
                   <option value="<?=$courses->id;?>" > <?=$courses->course_name;?></option>
                   <?php endforeach;?>
               </select>
              </div>
          </div>
      </div>
       </form>
       <div class="row">
           <div class="col-md-12">
               <div class="printStudentRecord">
                   
               </div>
           </div>
       </div>
    </div>
   
</div>
    </div>
</div>
</div>
<script>

</script>