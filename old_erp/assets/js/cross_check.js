var id = $("#hiddenID").val();
//Check Student Mobile No
$(document).ready(function(){
    $(".checkMobile").on('keyup',function(){
        $("#takeAction").attr('disabled','');
        var mobVal = $(this).val();
        var data = {'mobile':mobVal,csrf_token:$('input[name=csrf_token]').val(),'id':id};
        var mobDigit = mobVal.length;
        if(mobDigit==10){
            $.ajax({
                method:"POST",
                url:"student/checkMobileNo",
                data:data,
                dataType:'json',
                beforeSend:function(){
                    $(".showMe").html('Mobile No <font class="text-danger">Checking....</font>');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="No Already Exists"){
                        $(".showMe").html('Mobile No <font style="color:red">'+data.msg+'</font>');
                    }else if(data.msg=="Go Ahead !"){
                        $(".showMe").html('Mobile No <font style="color:green">'+data.msg+'</font>');
                    $("#takeAction").removeAttr('disabled');
                    }
                }
            })
        }else {
            $(".showMe").html('Mobile No');
        }
    });
});
//Check Student's mother Mobile No
$(document).ready(function(){
    $(".mother_mobile").on('keyup',function(){
        $("#takeAction").attr('disabled','');
        var motherMobVal = $(this).val();
        var data = {'mother_mobile':motherMobVal,csrf_token:$('input[name=csrf_token]').val(),'id':id};
        var motherMobDigit = motherMobVal.length;
        if(motherMobDigit==10){
            $.ajax({
                method:"POST",
                url:"student/checkMotherMobileNo",
                data:data,
                dataType:'json',
                beforeSend:function(){
                    $(".mother_no").html('Mother\'s Mobile No <font style="color:#f90">Checking....</font>');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="Mother No Already Exists"){
                        $(".mother_no").html('Mother\'s Mobile No <font style="color:red">'+data.msg+'</font>');
                    }else if(data.msg=="Go Ahead !"){
                        $(".mother_no").html('Mother\'s Mobile No <font style="color:green">'+data.msg+'</font>');
                    $("#takeAction").removeAttr('disabled');
                    }
                }
            })
        }else {
            $(".mother_no").html('Mother\'s Mobile No');
        }
    });
});
//Now Check Roll No
$(document).ready(function(){
    $(".checkRollNo").on('keyup',function(){
        $("#takeAction").attr('disabled','');
        var RollVal = $(this).val();
        var data = {'roll_no':RollVal,csrf_token:$('input[name=csrf_token]').val(),'id':id};
        var rollDigit = RollVal.length;
        if(rollDigit>2){
           $.ajax({
                method:"POST",
                url:"student/checkRollNo",
                data:data,
                dataType:'json',
                beforeSend:function(){
                    $(".showErrorRollNo").html('<font style="color:#792498">Checking....</font>');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="Roll No Already Exists"){
                        $(".showErrorRollNo").html('<font style="color:red">'+data.msg+'</font>');
                    }else if(data.msg=="Go Ahead !"){
                        $(".showErrorRollNo").html('<font style="color:green">'+data.msg+'</font>');
                    $("#takeAction").removeAttr('disabled');
                    }
                }
            }) 
        } else if(rollDigit==""){
                  $("#takeAction").removeAttr('disabled');
                  } else{
             $(".showErrorRollNo").html('');
        }
    });
});
//Now Check Roll No
$(document).ready(function(){
    $(".checkRegNo").on('keyup',function(){
        $("#takeAction").attr('disabled','');
        var RegNo = $(this).val();
        var data = {'reg_no':RegNo,csrf_token:$('input[name=csrf_token]').val(),'id':id};
        var regDigit = RegNo.length;
        if(regDigit>2){
           $.ajax({
                method:"POST",
                url:"student/checkRegNo",
                data:data,
                dataType:'json',
                beforeSend:function(){
                    $(".showErrorRegNo").html('<font style="color:#792498">Checking....</font>');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="Reg No Already Exists"){
                        $(".showErrorRegNo").html('<font style="color:red">'+data.msg+'</font>');
                    }else if(data.msg=="Go Ahead !"){
                        $(".showErrorRegNo").html('<font style="color:green">'+data.msg+'</font>');
                    $("#takeAction").removeAttr('disabled');
                    }
                }
            }) 
        } else if(regDigit==""){
                  $("#takeAction").removeAttr('disabled');
                  } else{
             $(".showErrorRegNo").html('');
        }
    });
});
//now check application no
$(document).ready(function(){
    $(".father_mobile").on('keyup',function(){
        $("#takeAction").attr('disabled','');
        var parents_mobile = $(this).val();
        var data = {'parents_mobile':parents_mobile,csrf_token:$('input[name=csrf_token]').val(),'id':id};
        var f_mobile = parents_mobile.length;
        if(f_mobile==10){
           $.ajax({
                method:"POST",
                url:"student/checkFatherNo",
                data:data,
                dataType:'json',
                beforeSend:function(){
                    $(".showErrorPn").html('<font style="color:#792498">Checking....</font>');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="Father No Already Exists"){
                        $(".showErrorPn").html('<font style="color:red">'+data.msg+'</font>');
                    }else if(data.msg=="Go Ahead !"){
                        $(".showErrorPn").html('<font style="color:green">'+data.msg+'</font>');
                    $("#takeAction").removeAttr('disabled');
                    }
                }
            }) 
        }else{
             $(".showErrorPn").html('');
        }
    });
});
//now check aadhar card no:
$(document).ready(function(){
    $(".checkAadharNo").on('keyup',function(){
         $("#takeAction").attr('disabled','');
        var aadharVal = $(this).val();
        var data = {'aadhar_no':aadharVal,csrf_token:$('input[name=csrf_token]').val(),'id':id};
        var aadharDigit = aadharVal.length;
        if(aadharDigit==12){
           $.ajax({
                method:"POST",
                url:"student/checkAadharCardNo",
                data:data,
                dataType:'json',
                beforeSend:function(){
                    $(".showErrorAadharNo").html('<font style="color:#792498">Checking....</font>');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="Aadhar Card No Already Exists"){
                        $(".showErrorAadharNo").html('<font style="color:red">'+data.msg+'</font>');
                    }else if(data.msg=="Go Ahead !"){
                        $(".showErrorAadharNo").html('<font style="color:green">'+data.msg+'</font>');
                    $("#takeAction").removeAttr('disabled');
                    }
                }
            }) 
        }else if(aadharDigit==""){
             $(".showErrorAadharNo").html('');
            $("#takeAction").removeAttr('disabled');
        }else{
             $(".showErrorAadharNo").html('<font style="color:red">Invalid Aadhar no.</font>');
        }
    });
});
//Add Session Function
       $(document).ready(function(){
           $(".addSession").click(function(){
                   $(".other_details_body").css({'width':'100%'});
                   $(".closer").css({'opacity':'1','visibility':'visible'});
                    $(".other_cards_hide").show('slow');
//                   $("body").css("overflow", "hidden");
           });
           $(".closer").on('click',function(){
               $(".other_details_body").css({'width':'0'});
               $(".closer").css({'opacity':'0','visibility':'hidden'});
               $(".other_cards_hide").hide('slow');
//                $("body").css("overflow", "auto");
           })
       });