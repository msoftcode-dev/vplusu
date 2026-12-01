<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
               <?php $settings = $this->db->get_where('settings',['id'=>1])->row(); ?>
                <div class="row">
                    <div class="col-lg-4 col-md-5">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="author">
                                  <img class="avatar border-white" src="images/<?=$admin->img;?>" alt="..."/>
                                  <h4 class="title"><?=$admin->first_name;?> <?=$admin->last_name;?><br />
                                     <a href="#"><small><?php
                                         $g_id = $admin->group_id;
                                         $q = $this->db->query("select * from erp_group_name where id='$g_id'");
                                         $power = $q->row()->group_n;
                                         ?>
                                        @<?=ucfirst($power);?></small></a>
                                  </h4>
                                </div>
                                <div class="text-center change-pass">
                                    <button class="btn btn-info btn-fill btn-wd" onclick="ChangePassword(<?=$id;?>)">Change Password</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-7">
                        <div class="card border-left-primary shadow h-100 mb-4">
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">Edit Profile</h6>
                            </div>
                            <div class="card-body">
                                 <?=form_open("profile/update/{$id}");?>
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Institute/School</label>
                                                <input type="text" class="form-control form-control-user" disabled placeholder="Institute/School" value="<?=$settings->main_title;?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Contact Info</label>
                                                 <?=form_error('mobile_no','<div class="text-danger pull-right">','</div>');?>
                                                <input type="text" class="form-control form-control-user" name="mobile_no" placeholder="Mobile No" value="<?=$admin->mobile_no;?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Email address</label>
                                                 <?=form_error('email','<div class="text-danger pull-right">','</div>');?>
                                                <input type="email" class="form-control form-control-user" placeholder="Email" name="email" value="<?=$admin->email;?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>First Name</label>
                                                 <?=form_error('first_name','<div class="text-danger pull-right">','</div>');?>
                                                <input type="text" class="form-control form-control-user" name="first_name" placeholder="First Name" value="<?=$admin->first_name;?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Last Name</label>
                                                 <?=form_error('last_name','<div class="text-danger pull-right">','</div>');?>
                                                <input type="text" class="form-control form-control-user" name="last_name" placeholder="Last Name" value="<?=$admin->last_name;?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-info btn-fill btn-wd">Update Profile</button>
                                    </div>
                                    <div class="clearfix"></div>
                                        <?=form_close();?>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
         

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h6 class="m-0 font-weight-bold text-primary">Change Password</h6>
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
                  <button type="submit" id="change" class="btn btn-primary btn-fill btn-wd">Change</button>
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
    $("#myModal").modal("show");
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
            dataType:'json',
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

</script>
  