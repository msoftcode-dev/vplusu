//crsf value
var crsf_token_name = $("#crsf_token_name").val();
var crsf_token_val = $("#crsf_token_val").val();
// console.log(crsf_token_name+'-'+crsf_token_val);
jQuery(document).on("blur","#rollNumberWise",function(e){
    if($(this).text().length < 4){
        alert('Please enter roll no minimum 4 character');
    }else{                
        var roll_no = $(this).text();
        var id = $(this).data("id");
        $.ajax({
            type: "POST",
            url: "results/updateRollNo", 
            data: {'id':id,'roll_no':roll_no,csrf_token:$('input[name=csrf_token]').val()},
            dataType: "json",
            success: function (response) {
                $('input[name=csrf_token]').val(response.token);
                if(response.msg == "Roll No Updated Successfully"){
                    $("#printFeeMsg").html(response.msg).addClass('text-success');
                }else{
                    alert(response.msg);
                }
            }
        });
    }
});
//crsf value
jQuery(document).on("blur","#annualFeeUpdate",function(e){
    if(isNaN($(this).text()) == true){
        alert('Please enter numeric value only');
    }else{                
        var fee = $(this).text();
        var id = $(this).data("id");
        $.ajax({
            type: "POST",
            url: "student/updateAnnualFee", 
            data: {'id':id,'fee':fee,csrf_token:$('input[name=csrf_token]').val()},
            dataType: "json",
            success: function (response) {
                $('input[name=csrf_token]').val(response.token);
                if(response.msg == "Fee Updated Successfully"){
                    $("#printFeeMsg").html(response.msg).addClass('text-success');
                }else{
                    alert(response.msg);
                }
            }
        });
    }
});
$(document).ready(function(){
    $("#getRollNo").submit(function(e){
       e.preventDefault();
        var data = $(this).serializeArray();
        $.ajax({
            method:"POST",
            url:"student/FetchRecordViaAjax",
            data:data,
            dataType:'json',
            beforeSend:function(){
                 $(".spinner").fadeIn('slow');
            },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                $(".printStudentRecord").html(data.popup);
                 $(".spinner").fadeOut('slow');
            }
        })
    });
    // $(".viewStudent").click(function(){
    //     var std_id = $(this).data('id');
    //     var course_id = $(this).data('course');
    //     var data = {'std_id':std_id, 'course_id':course_id,csrf_token:$('input[name=csrf_token]').val()};
    //     $.ajax({
    //         method:"POST",
    //         url:"student/FetchRecordViaAjax",
    //         data:data,
    //         dataType:'json',
    //         beforeSend:function(){
    //              $(".spinner").fadeIn('slow');
    //         },
    //         success:function(data){
    //             $('input[name=csrf_token]').val(data.token);
    //             $("#costumModalStudent").modal('show');
    //             $(".printStudentRecord").html(data.popup);
    //              $(".spinner").fadeOut('slow');
    //         }
    //     })
    // });
});
jQuery(document).on("click",".whatsaap_verification_process",function(e){ 
    var getFatherName = $("#getFatherName").val();
    var getFatherMobileNo = $("#getFatherMobileNo").val();
    var data = {'mobile_no':getFatherMobileNo, 'father_name':getFatherName,csrf_token:$('input[name=csrf_token]').val()};
    $.ajax({
        method:"POST",
        url:"student/verify_wa_no",
        data:data,
        dataType:'json',
        beforeSend:function(){
             $(".showErrorPn").text('we are checking....');
        },
        success:function(data){
            $('input[name=csrf_token]').val(data.token);
            $(".showErrorPn").text('');
        }
    })
});
jQuery(document).on("click",".viewStudent",function(e){ 
    var std_id = $(this).data('id');
    var course_id = $(this).data('course');
    var data = {'std_id':std_id, 'course_id':course_id,csrf_token:$('input[name=csrf_token]').val()};
    $.ajax({
        method:"POST",
        url:"student/FetchRecordViaAjax",
        data:data,
        dataType:'json',
        beforeSend:function(){
             $(".spinner").fadeIn('slow');
        },
        success:function(data){
            $('input[name=csrf_token]').val(data.token);
            $("#costumModalStudent").modal('show');
            $(".printStudentRecord").html(data.popup);
             $(".spinner").fadeOut('slow');
        }
    })
});
$("#fetchAttReport").submit(function(e){
    e.preventDefault();
    var data = $(this).serializeArray();
     $.ajax({
            method:"POST",
            url:"attendance/FetchRecordViaAjax",
            data:data,
            beforeSend:function(){
                 $(".spinner").fadeIn('slow');
            },
            success:function(data){
                $(".printReport").html(data);
                 $(".spinner").fadeOut('slow');
            }
        })
});
$(document).ready(function(){
   $("#getStudentDashboard").submit(function(e){
    e.preventDefault();
    var error_icon = '<i class="fas fa-exclamation-circle"></i>';
    var before_icon = '<i class="fas fa-spinner fa-spin"></i>';
    var error = ' <h6 class="animated shake text-danger">'+error_icon + ' Please do not blank roll no field</h6>';
    var before = ' <h6 class="animated rubberBand text-success">'+before_icon + ' Loading........</h6>';
    var roll_no = $("#search-box").val();
    var data = {'roll_no':roll_no,csrf_token:$('input[name=csrf_token]').val()};
    if(roll_no != ""){
        $.ajax({
           method:"POST",
            url:"student/gatDashData",
            data:data,
            beforeSend:function(){
                $(".getDashResultHere").html(before);
            },
            success:function(data){
              $(".getDashResultHere").html(data);  
            }
        })
    }else{        
        $(".getDashResultHere").html(error);
    }
   }) 
});
$(document).ready(function(){
     $(".drop-box").chosen({no_results_text: "Oops, nothing match!", max_shown_results:8});
    $("#search-box").keyup(function(){
        var keyword = $(this).val();
        var boxWidth = 79;
        var data = {'keyword':keyword,csrf_token:$('input[name=csrf_token]').val()};
        if(keyword.length>0){
		$.ajax({
		type: "POST",
		url: "student/serachRollNoViaAjax",
		data:data,
        dataType:'json',
		success: function(data){
            $('input[name=csrf_token]').val(data.crsf_token);
			$("#suggesstion-box").fadeIn("slow");
			$("#suggesstion-box").html(data.list);
			$("#suggesstion-box").css({"background":"#fff","box-shadow": "-2px 3px 3px #cacaca",'position':'absolute','width':boxWidth+'vh','z-index':'9999'});
			$("#search-box").css("background","#FFF");
			$("#search-box").attr("autocomplete","off");
		}
		});
        }else{
			$("#suggesstion-box").html('');
        }
	});
    $(document).on('click','.my-list',function(){
        $("#search-box").val($(this).text());
        $("#getStdId").val($(this).data('std'));
        $("#suggesstion-box").html('');  
    });
});
//setting moad call
 $("#ModalTabPrintSet").on('click',function(){
        $("#myPrintModal").modal();
    });
    $("#myPrintModal").on('hidden.bs.modal',function(){
        var imgSrc = $("#print_logo").val(); 
        var valueIn = imgSrc.replace('https://erp.vplusu.com/images/','');
        if (imgSrc == '')  {
            var imagem = 'img/placeholder.png';
           $('#print_img').attr('src',imagem);
        } else {
            $("#print_img").attr('src',imgSrc);
            $(".appearLogo").attr('src',imgSrc);
        }

        $("#print_logo").val(valueIn); 
    });
    $(".print-tab").on('click',function(){
    var imagem = 'img/placeholder.png';
    $('#print_img').attr('src',imagem);
    $('#print_logo').val('');
    });
 $("#printSetting").submit(function(e){
           e.preventDefault(); 
            var data = $(this).serializeArray();
            var print_logo = $(".print_logo").val();
            if(print_logo !=""){
            $.ajax({
                method:"POST",
                url:"setting/updatePrintSetting",
                data:data,
                beforeSend:function(){
                   $(".spinner").fadeIn('slow');
                    $("#printSets").text('Saving......');
                },
                success:function(data){
                    if(data=="Saved"){
                     $("#printSets").text(data);
                     $(".spinner").fadeOut('slow');
                     window.location.href = "setting/manage";
                    }else if(data=="Error, not Saved"){
                        $("#printSets").text(data);
                     $(".spinner").fadeOut('slow');
                    }
                }
            })
            }else{
                $(".print_error_logo").addClass('shake').html('<span class="text-danger">Don\'t leave blank logo field');
            }
        });
    $(document).ready(function(){
       $(".sideBgColor").change(function(){
          var bg = $(this).val();      
           $("#accordionSidebar").removeClass('bg-gradient-light bg-gradient-primary bg-gradient-success bg-gradient-info bg-gradient-warning bg-gradient-danger bg-gradient-dark').addClass(bg);
       });  
        $(".sideFontColor").change(function(){
          var clr = $(this).val();   
           $(".sidebar>.nav-item>.nav-link>i").removeClass('light-white creame-color light-yellow light-green black dark-gray').addClass(clr);
           $(".sidebar-dark>.nav-item>.nav-link").removeClass('light-white creame-color light-yellow light-green black dark-gray').addClass(clr);
           $(".sidebar-brand-text").removeClass('light-white creame-color light-yellow light-green black dark-gray').addClass(clr);
       });
        $("#mainSetting").submit(function(e){
           e.preventDefault(); 
            var data = $(this).serializeArray();
            var main_logo = $(".main_logo").val();
            if(main_logo !=""){
            $.ajax({
                method:"POST",
                url:"setting/updateMainSetting",
                data:data,
                dataType:'json',
                beforeSend:function(){
                   $(".spinner").fadeIn('slow');
                    $("#mainSets").text('Saving......');
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    if(data.msg=="Saved"){
                     $("#mainSets").text(data.msg);
                     $(".spinner").fadeOut('slow');
                     window.location.href = "setting/manage";
                    }else if(data.msg=="Error, not Saved"){
                        $("#mainSets").text(data.msg);
                     $(".spinner").fadeOut('slow');
                    }
                }
            })
            }else{
                $(".error_logo").addClass('shake').html('<span class="text-danger">Don\'t leave blank logo field');
            }
        });
    });
