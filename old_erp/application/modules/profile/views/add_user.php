<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
  <?=form_open("profile/create/{$id}",['onsubmit'=>'return accountValid()','name'=>'validForm']);?>
    <div class="row">
        <div class="col-lg-4 col-md-5">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                   <p>Profile Image</p>
                    <div class="text-center">
                        <div class="row">
                            <div class="col-md-12">
                                 <?php
                        if(is_numeric($id)){
                          $image2 = "images/".$img;
                          $img_val = $img;
                        }else
                        {
                          $image2 = "img/no-image.png";
                           $img_val = "";
                        }
                        ?>    
                        <a id="ModalTab" ><img src="<?php if($img_val==NULL){echo "img/no-image.png";}else{ echo $image2;}?>" alt="" id="prev_img" class="placeholder"></a>
                        <br>
                        <a class="btn btn-danger text-white sl hider-tab" id="apagar">Remove Picture</a>
                        <input type="hidden" value="<?=$img_val;?>" class="form-control" id="img_name" name="img">
                            </div>
                        </div>
                        
                    </div>
                    <?php if(is_numeric($id)) { ?>
                         <br>
                          <div class="row">
                              <div class="col-md-12">                                  
                            <div class="text-center">
                            <p class="btn btn-info btn-fill btn-wd" onclick="ChangePassword(<?=$id;?>)">Change Password</p>
                            </div>
                              </div>
                          </div>
                          <?php } ?>
                          <div class="row">
                            <div class="col-md-12 text-center">
                               <br>
                               <?php if($linked_teacher_id != 0){ $fade = ""; $btn = "display:none";}else{ $fade = "fade"; $btn ="display:inline-block";} ?>
                                <a href="javascript:void(0);" class="btn btn-success linkStaff " style="<?=$btn;?>"><i class="fas fa-fw fa-link"></i> Link Teacher ?</a>
                            </div>                            
                            <div class="col-md-12 hideShow <?=$fade;?>">
                               <br>
                                <div class="form-group text-left">
                                    <label for="">Link Teacher to this user</label>
                                    <select name="linked_teacher_id" id="selectSatff" class="form-control form-control-select">
                                        <option value="">Select Teacher</option>
                                        <?php $run = $this->db->get_where('erp_staff',['status'=>1]);
                                        if($run->num_rows()>0){ ?> 
                                        <?php foreach($run->result() as $key => $staff) : ?>
                                        <?php if(!in_array($staff->id,$linked_ids)){?>
                                        <option value="<?=$staff->id;?>" <?php if($staff->id==$linked_teacher_id){ echo 'selected="selected"';} ?> > <?=$staff->staff_name;?></option>
                                        <?php } else if(is_numeric($linked_teacher_id)){?>
                                        <option value="<?=$staff->id;?>" <?php if($staff->id==$linked_teacher_id){ echo 'selected="selected"';} ?> > <?=$staff->staff_name;?></option>
                                        <?php } ?>
                                        <?php endforeach;?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8 col-md-7">
            <div class="card border-left-warning shadow h-100">
                <div class="card-header">
                    <h4 class="title"><?=$heading;?></h4>
                </div>
                <div class="card-body">
                    
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" class="form-control form-control-user" name="first_name" placeholder="First Name" value="<?=$first_name;?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" class="form-control form-control-user" name="last_name" placeholder="Last Name" value="<?=$last_name;?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Select Group</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    echo form_dropdown('group_id', $groups, $group_id, $extra_data);
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Contact Info</label>
                                    <input type="text" class="form-control form-control-user" name="mobile_no" placeholder="Mobile No" value="<?=$mobile_no;?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Email address</label>
                                     <?=form_error('email','<div class="text-danger pull-right">','</div>');?>
                                    <input type="email" class="form-control form-control-user" placeholder="Email" name="email" value="<?=$email;?>" required>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Designation</label>
                                    <input type="text" class="form-control form-control-user" name="designation" placeholder="Designation" value="<?=$designation;?>" required>
                                </div>
                            </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                     <label>Select Status</label>
                                    <?php
                                    $extra_data = ['class'=>'form-control form-control-select','required'=>'required'];
                                    $option = array(
                                    "1"=>"Enable",
                                    "0"=>"Disable"
                                    );
                                    echo form_dropdown('status', $option, $status, $extra_data);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php if(!is_numeric($id)){ ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                   <label for="password">Password</label>
                                  <div id="password_error" class="text-warning pull-right"></div>
                                    <input type="text" class="form-control form-control-user" name="password" placeholder="User Password" id="pass">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                  <label for="c_password">Verify Password</label>
                                   <div id="c_pass_error" class="text-warning pull-right"></div>
                                    <input type="password" class="form-control form-control-user" placeholder="Re-Enter Your Password" id="c_pass" name="c_pass">
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <div class="text-center">
                            <button type="submit" name="submit" value="Submit" class="btn btn-info btn-fill btn-wd"><?=$save_btn;?></button>
                        </div>
                        <div class="clearfix"></div>
                          <?=form_close();?>
                          
                </div>
            </div>
        </div>
    </div>
    </div>
 <!-- Modal -->
  <div class="modal fade" id="myPassModal" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Change Password</h4>
        </div>
        <div class="modal-body">
           <?=form_open("",['onsubmit'=>'return accountValid()','name'=>'validForm','id'=>'senData']);?>
              <div class="content">
            <div class="container-fluid">
             <div class="row">
            <div class="col-md-12">
               <div id="msg"></div>
                <div class="form-group">
                    <label>Password</label>
                     <div id="password_error" class="text-warning pull-right"></div>
                    <input type="text" name="password" class="form-control form-control-user" placeholder="Enter Your Password" id="password">
                </div>
            </div>
             </div>
              <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Confirm Password</label>
                     <div id="c_pass_error" class="text-warning pull-right"></div>
                    <input type="password" name="c_pass" class="form-control form-control-user" placeholder="Re-Type Your Password" id="confirm_password">
                </div>
            </div>
             </div>
             <div class="text-center">
                  <button type="submit" id="change" class="btn btn-default">Change</button>
             </div>
              </div>
            </div>
         <?=form_close();?>
        </div>
        <div class="modal-footer">
         
        </div>
      </div>
    </div>
  </div>
<!--  Ajax change password function-->
  <script type="text/javascript">
function ChangePassword(id){
    $("#myPassModal").modal("show");
    $("#senData").on('submit',function(event){
       event.preventDefault();
        var password = $("#password").val();
        var data = {"id":id,"password":password,csrf_token:$('input[name=csrf_token]').val()};
        if($('#password').val() == $('#confirm_password').val() && $('#password').val() != '' &&  $('#confirm_password').val() != '')
        {
        $.ajax({
            url:"profile/changePass",
            method:"POST",
            data:data,
            beforeSend:function(){
                    $("#change").text("Changing...");
                },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                $("#msg").html(data.msg);
                $("#change").text("Changed");
                $("#password").val(' ');
                $("#c_p").val('');
            }
        });
        }else{
            $("#msg").html("<span class='text-danger text-center'>Both Fields are Required Or Password Not Match</span>");
        }
    });
}
</script>
 <script>
$(document).ready(function(){
   $(".linkStaff").click(function(){
       $(".hideShow").toggleClass('show');
   }) 
});
</script>