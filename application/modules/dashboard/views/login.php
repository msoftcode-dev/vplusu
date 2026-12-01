<?php $settings = $this->db->get_where('settings',['id'=>1])->row(); 
if(get_cookie('username') != ""){
    $username = get_cookie('username');
    $password = get_cookie('password');
    $checked = "checked";
}else{
    $username = "";
    $password = "";
    $checked = "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<link rel="icon" type="image/png" sizes="128x100" href="img/ico.png">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

	<title><?=$settings->main_title." ".$settings->main_sub_title;?> | ERP System</title>
    <base href="<?=base_url();?>">
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/login.css" rel="stylesheet"/>
    <link href="assets/css/animate.min.css" rel="stylesheet"/>
    <!--  Fonts and icons     -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Muli:400,300|Oswald' rel='stylesheet' type='text/css'>
    <link href="assets/css/themify-icons.css" rel="stylesheet">
		</head>

<body>
            <div class="wrapper wrapper-full-page">
                <div class="full-page login-back-view">
                        <div class="container-fluid">
                            <div class="row">
                            <div class="col-md-7">
                                <div class="other-details">
                                 
                                   <div class="text-vol">
                                       <h2> MSOFTCODE <br> <font class="h2_font">an Ideal ERP System</font></h2>
                                   </div>
                                    <div class="c_logo">
                                        <img src="img/erp_logo.png" alt="">
                                    </div>
                                </div>
                                
                            </div>
                            <div class="col-md-5 form-card">
                               
                                <div class="form-area">
                                 <?php if($failed = $this->session->flashdata('login_failed')): ?>
                                        <div class="alert-danger-login alert alert-dismissible alert-danger">
                                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                                            <p><?php echo $failed; ?></p>
                                        </div>
                                    <?php endif; ?>
                                <div class="card">
                                     <div class="card-header">
                                         <?php if($settings->main_logo != ""){
                                            $img = "images/".$settings->main_logo;
                                        }else{
                                            $img = "img/logo.png";
                                        } ?>
                                         <img src="<?=$img;?>" alt="">
                                         <h3 class="title"><?=$settings->main_title;?> <br> <span class="sub"><?=$settings->main_sub_title;?></span></h3>
                                     </div>
                                      <div class="card-header">
                                          <h3 class="sec_title"><span class="c">M</span><span class="o">S</span><span class="l">OFT</span><span class="lo">C</span><span class="red">ODE</span> <span class="erp">ERP <sup>v3.01</sup> System</span></h3>
                                      </div>
                                       <!-- <form method="post" action="check/login"> -->
                                           <?php echo form_open("check/login",['method'=>'post']);?>
                                    <div class="card-content">
                                        <div class="form-group">
                                            <label>User Name</label>
                                            <input type="text" id="placeWali" class="form-control input-no-border" name="mobile_no" autocomplete="off" value="<?=$username;?>">
                                            <div class="place-class d-none">Mobile No</div>
                                        </div>
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" id="PasswordWali" class="form-control input-no-border" name="password" value="<?=$password;?>">
                                            <div class="place-class-pass d-none">Password</div>
                                        </div>
                                        <div class="form-group">
                                            <div class="text-right"><input type="checkbox" name="always_login" id="alwaysLogin" value="1" <?=$checked;?>> Always Login</div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <input type="submit" class="btn btn-fill btn-wd my-personal-setting" name="submit" value="Enter">
                                        <div class="forgot">
                                            <a href="javascript:void(0);" class="ForegtPassword">Forgot your password?</a>
                                        </div>
                                    </div>
                                     </form>
                                </div>
                             
                                </div>
                               <div class="row">
                                <footer class="footer footer-transparent">
                    <div class="copyright">
                        &copy; <script>document.write(new Date().getFullYear())</script>, made with <i class="fa fa-heart heart"></i> by <a href="http://www.msoftcode.com">MSOFTCODE</a>
                    </div>
            </footer>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
<!-----reset modal----->
<div class="modal fade animated flipInX" id="myForgetWindow" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content border-radius-0  border-left-success">
        <div class="modal-header">
         <h3 style="display: inline;" class="changeTextHeader">Forgot Password </h3>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body" id="ForgetModal">
           <div class="context">
               <div class="email_div">
                   <form action="" method="post" id="resetPassword">
                   <div class="form-group">
                       <label for="EmailVerification">Register Mobile</label>
                       <input type="text" name="mobile_no" placeholder="Enter Your Register Mobile No" class="form-control form-control-user" style="border-radius:0 !important" id="emailId">
                   </div>
                   <div class="form-group">
                       <button type="submit" value="Reset" class="btn btn-success">Send Link</button>
                   </div>
               </form>
               </div>
               <div class="otp_div" style="display:none">
                   <form action="" method="post" class="optCheck">
                   <div class="form-group">
                   <label for="OtpVerification">Please Enter Your OTP</label>
                   <input type="text" name="otp" placeholder="Enter Your OTP" class="form-control form-control-user" style="border-radius:0 !important" id="OtpVerification">
                   </div><input type="hidden" id="getMail" />
                      <div class="form-group">
                       <button type="submit" value="Verify" class="btn btn-danger">Verify OTP</button>
                   </div></form>
               </div>
               <div class="pass_cahnge_div" style="display:none">
                   <form action="" method="post" id="MyChangePassword">
                   <div class="form-group">
                   <label for="ChangePassword">New Password</label>
                   <input type="password" name="password" placeholder="Enter Your New Password" class="form-control form-control-user" style="border-radius:0 !important" id="PasswordChanges" autocomplete="off">
                   </div>
                     <div class="form-group">
                         <label for="ConfirmPassword">Confirm Password</label>
                         <input type="password" placeholder="Confirm Password" class="form-control form-control-user" style="border-radius:0 !important" id="PasswordConf" autocomplete="off">
                     </div>
                      <div class="form-group">
                       <button type="submit" value="CrossCheck" class="btn btn-danger">Update Password</button>
                   </div></form>
               </div>
           </div>
        </div>
      </div>
    </div>
  </div>
<!-----reset modal----->
<div class="modal fade animated zoomIn" id="mySuccessModal" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content border-radius-0  border-left-success">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" style="margin-top: -15px;font-size: 2em;">&times;</button>
        </div>
        <div class="modal-body" id="promoteModal">
           <div class="context">
               <div class="row">
                   <div class="col-sm-2">
                       <img src="img/smiley.gif" alt="">
                   </div>
                   <div class="col-sm-10">
                       <h5 class="textPrintModal"></h5>
                   </div>
               </div>
           </div>
        </div>
      </div>
    </div>
  </div>
</body>

	<!--   Core JS Files. Extra: TouchPunch for touch library inside jquery-ui.min.js   -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js" type="text/javascript"></script>
	<script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
	<!-- <script src="assets/js/demo.js"></script> -->
<script>
   $(window).load(function() {
       if($("#alwaysLogin").is(':checked')){
           let alwaysLogin = $("#alwaysLogin").val();
           let submit = $(".my-personal-setting").val();
           let mobile = $("#placeWali").val();
           let password = $("#PasswordWali").val();
           var data = {'submit':submit,'always_login':alwaysLogin,'mobile_no':mobile,'password':password,csrf_token:$('input[name=csrf_token]').val()};
           $.ajax({
               type: "POST",
               url: "check/always_login",
               data: data,
               dataType: "json",
               success: function (response) {
                   $('input[name=csrf_token]').val(data.token);
                   if(response.msg=="done"){
                       window.location.href = "erp";
                   }
               }
           });
       }
   });
    $(document).ready(function(){
  $("#placeWali").focusin(function(){
    $(".place-class").addClass("add-place-class");
  });
    $("#placeWali").focusout(function(){
        var valInput = $("#placeWali").val();
        if(valInput==''){
        $(".place-class").removeClass("add-place-class");
        }else{
            $(".place-class").addClass("add-place-class");
        }
  });
});
    $(document).ready(function(){
  $("#PasswordWali").focusin(function(){
    $(".place-class-pass").addClass("add-place-class-pass");
  });
    $("#PasswordWali").focusout(function(){
        var valInputPass = $("#PasswordWali").val();
        if(valInputPass==''){
    $(".place-class-pass").removeClass("add-place-class-pass");
        }else{
            $(".place-class-pass").addClass("add-place-class-pass");
        }
  });
});
    $(document).ready(function(){
        $(".ForegtPassword").on('click',function(){
            $("#myForgetWindow").modal("show");
        });
        
        
        $("#resetPassword").submit(function(e){
           e.preventDefault();
           var mobile_no = $("#emailId").val();
            if(mobile_no.length == 10){
                $.ajax({
                   method:"POST",
                    url:"check/SetPassword",
                    data: "mobile_no="+mobile_no,
                    success:function(data){
                        if(data=="Mobile No Not Registered"){
                            alert(data);
                        }else if(data=="Otp Sent your Registered Mobile No"){
                            $(".email_div").fadeOut("slow");
                            $(".otp_div").fadeIn("slow");
                            $("#getMail").val(mobile_no);
                            $(".changeTextHeader").text("Enter OTP");
                        }
                    }
                });
            }else{
                alert("Please enter valid mobile no");
            }
        });
        
    });
    $(document).ready(function(){
       $(".optCheck").on('submit',function(e){
           e.preventDefault();
           var otp =  $("#OtpVerification").val();
            var mobile_no = $("#getMail").val();
            var data = {'otp':otp,'mobile_no':mobile_no};
            if(otp !=""){
                $.ajax({
                    method:"POST",
                    url:"check/VerifyOtpNow",
                    data:data,
                    success:function(data){
                        if(data=="OTP Matched, Create A New Password"){
                            alert(data);
                            $(".pass_cahnge_div").fadeIn("slow");
                            $(".otp_div").fadeOut();
                            $(".changeTextHeader").text("Create New Password");
                        }else if(data=="OTP not Matched, Enter Valid OTP"){
                            alert(data);
                        }
                    }
                });
            }else{
                alert("Please Enter OTP");
            }
        });  
    });
    $(document).ready(function(){
        $("#MyChangePassword").submit(function(e){
            e.preventDefault();
            var password = $("#PasswordChanges").val();
            var c_password = $("#PasswordConf").val();
            var mobile_no = $("#getMail").val();
            var data = {'password':password, 'mobile_no':mobile_no};
            if(password != "" && (password == c_password)){
                $.ajax({
                    method:"POST",
                    url:"check/CahngePassword",
                    data:data,
                    success:function(data){
                        if(data=="Password has successfull cahnged"){
                            $("#myForgetWindow").modal('hide');
                            $("#mySuccessModal").modal('show');
                            $(".textPrintModal").text(data);
                        }else{
                            alert(data);
                        }
                    }
                    
                });
                
            }else{
                alert("Password not be Blank, password and confirm password should be same.");
            }
        });
        
    });
    </script>
</html>
