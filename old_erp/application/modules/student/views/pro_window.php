<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
        <?php if(isset($flash)){ echo $flash; }?>
<div class="row">
    <div class="col-md-8" style="margin:0 auto">
        <div class="card border-left-primary shadow mb-4 border-radius-0">
    <div class="card-header py-3">
       <?php $std_name = $this->db->get_where('students',['id'=>$id])->row()->student_name;?>
        <h5 class="m-0 font-weight-bold text-success">Hey ! you want to promote <?=$std_name;?> </h5>
    </div>
      <div class="card-body">
       <div class="verification">
               <form action="student/captchVerify" method="post" id="capVerify">
                   <div class="row">
                   <div class="col-md-6" style="margin:0 auto">
                       <div class="form-group pos_captcha">
                   <label for="Captcha">Please Verify for Promote <?=$std_name;?> to up level</label>
                   <input type="text" name="captcha" class="form-control form-control-user verCaptch" placeholder="Please Enter Captcha No">
                   
               <img src="student/CaptchaVerify" alt="" class="CaptchaVerify">
              
               </div>
                   </div>
               </div>
               <div class="row">
                   <div class="col-md-6" style="margin:0 auto">
                       <div class="text-left">
                            <button type="submit" name="submit" class="btn btn-primary btn-fill btn-wd" id="VerFication">Verify</button>  <span class="reload_btn"><i class="fas fa-fw fa-sync fa-lg text-white relodFunction"></i></span>
                        </div>
                   </div>
               </div>
               </form>
               <div class="row hideShowBtnPromote" style="display:none">
                   <div class="col-md-6 showErrorCaptcha" style="margin:0 auto">
                       <a href="student/promoteStudent/<?=$id;?>" class="btn btn-fill btn-danger my-btn-setting">Promote <?=$std_name;?> to Up Class </a>
                       <div class="verificationMsg text-success" style="padding:10px 0"></div>
                   </div>
               </div>
       </div>
    </div>
</div>
    </div>
</div>
</div>
<input type="hidden" id="uri_seg" value="<?=$uri = $this->uri->segment(1);?>">

<script>
$(document).ready(function(){
    $("#capVerify").submit(function(e){
        e.preventDefault();
        var data = $(".verCaptch").val();
        $.ajax({
            method:"POST",
            url:"student/captchVerify",
            data:"captcha="+data,
            beforeSend:function(){
                $(".spinner").fadeIn('slow');
            },
            success:function(data){
                if(data=="Verify"){
                    $(".hideShowBtnPromote").show('slow');
                    $(".verificationMsg").html("Captcha Code Verified, Click Above Button And Promote this Student");
                }else if(data=="Failed"){
                    $(".hideShowBtnPromote").show('slow');
                    $(".showErrorCaptcha").html('<font class="text-danger" style="line-height: 3;">Please Try Again, Your Captcha Code is not Correct</font>');
                }
                $(".spinner").fadeOut('slow');
            }
        })
        
    });
    $(".relodFunction").click(function(){
        location.reload();
    })
});
</script>
