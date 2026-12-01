//add batch function
$('.addBatch').click(function(){
    $("#costumModal24").modal('show');
//    $(".save_btn").attr('disabled','disabled');
});
$("#addBatchName").submit(function(e){
    e.preventDefault();
    var data = $(this).serializeArray();
    var batch_name = $('#batch_name').val(); 
    var status = $("#status").val();
    var cog = '<i class="fas fa-sync fa-spin"></i>';
    var ok = '<i class="fas fa-check-square"></i>';
    var failed = '<i class="fas fa-exclamation-triangle"></i>';
    if(batch_name == ""){
       $('#batch_name').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'}); 
        $("#batch_label").html('<span class="text-danger">Enter Batch Name</span>');
    }else if(status == ""){
        $('#status').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'});
        $("#status_label").html('<span class="text-danger">Select Status</span>');
    }else{
        $.ajax({
            method:"POST",
            url:"batch/addBatch",
            data:data,
            beforeSend:function(){
             $(".save_btn").attr('disabled','disabled');
             $(".save_btn").removeClass('btn-danger').addClass('btn-warning');
             $(".save_btn").html(cog + ' Saving......');   
            },
            success:function(data){
              if(data=="Success"){
                  $('#batch_name').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $('#status').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $(".save_btn").html(ok + ' Saved'); 
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-primary');
                  $("#addBatchName")[0].reset();
                  window.location.href = "batch/manage";
              }  else{
                   $(".save_btn").html(failed + ' Opps, try again');
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-danger');
                  $(".save_btn").removeAttr('disabled');
              }
            }
        })
    }
})
//add batch function
//add class function
$('.addClass').click(function(){
    $("#costumModal23").modal('show');
//    $(".save_btn").attr('disabled','disabled');
});
$("#addClassName").submit(function(e){
    e.preventDefault();
    var data = $(this).serializeArray();
    var class_name = $('#class_name').val(); 
    var status = $("#status").val();
    var cog = '<i class="fas fa-sync fa-spin"></i>';
    var ok = '<i class="fas fa-check-square"></i>';
    var failed = '<i class="fas fa-exclamation-triangle"></i>';
    if(class_name == ""){
       $('#class_name').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'}); 
        $("#class_label").html('<span class="text-danger">Enter Class Name</span>');
    }else if(status == ""){
        $('#status').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'});
        $("#status_label").html('<span class="text-danger">Select Status</span>');
    }else{
        $.ajax({
            method:"POST",
            url:"classname/addClass",
            data:data,
            beforeSend:function(){
             $(".save_btn").attr('disabled','disabled');
             $(".save_btn").removeClass('btn-danger').addClass('btn-warning');
             $(".save_btn").html(cog + ' Saving......');   
            },
            success:function(data){
              if(data=="Success"){
                  $('#class_name').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $('#status').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $(".save_btn").html(ok + ' Saved'); 
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-primary');
                  $("#addClassName")[0].reset();
                  window.location.href = "classname/manage";
              }  else{
                   $(".save_btn").html(failed + ' Opps, try again');
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-danger');
                  $(".save_btn").removeAttr('disabled');
              }
            }
        })
    }
})
//add class function
//add sessions function
$('.addSession').click(function(){
    $("#costumModal22").modal('show');
//    $(".save_btn").attr('disabled','disabled');
});
$("#addSession").submit(function(e){
    e.preventDefault();
    var data = $(this).serializeArray();
    var sess_year = $('#sess_year').val(); 
    var status = $("#status").val();
    var cog = '<i class="fas fa-sync fa-spin"></i>';
    var ok = '<i class="fas fa-check-square"></i>';
    var failed = '<i class="fas fa-exclamation-triangle"></i>';
    if(sess_year == ""){
       $('#sess_year').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'}); 
        $("#sess_label").html('<span class="text-danger">Enter Session Year</span>');
    }else if(status == ""){
        $('#status').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'});
        $("#status_label").html('<span class="text-danger">Select Status</span>');
    }else{
        $.ajax({
            method:"POST",
            url:"sessions/addSession",
            data:data,
            beforeSend:function(){
             $(".save_btn").attr('disabled','disabled');
             $(".save_btn").removeClass('btn-danger').addClass('btn-warning');
             $(".save_btn").html(cog + ' Saving......');   
            },
            success:function(data){
              if(data=="Success"){
                  $('#sess_year').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $('#status').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $(".save_btn").html(ok + ' Saved'); 
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-primary');
                  $("#addSession")[0].reset();
                  window.location.href = "sessions/manage";
              }  else{
                   $(".save_btn").html(failed + ' Opps, try again');
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-danger');
                  $(".save_btn").removeAttr('disabled');
              }
            }
        })
    }
})
//add sessions function
//add subject function
$('.addSubject').click(function(){
    $("#costumModal21").modal('show');
//    $(".save_btn").attr('disabled','disabled');
});
$("#addSubject").submit(function(e){
    e.preventDefault();
    var data = $(this).serializeArray();
    var subject_name = $('#subject_name').val(); 
    var status = $("#status").val();
    var cog = '<i class="fas fa-sync fa-spin"></i>';
    var ok = '<i class="fas fa-check-square"></i>';
    var failed = '<i class="fas fa-exclamation-triangle"></i>';
    if(subject_name == ""){
       $('#subject_name').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'}); 
        $("#subject_label").html('<span class="text-danger">Enter Subject Name</span>');
    }else if(status == ""){
        $('#status').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'});
        $("#status_label").html('<span class="text-danger">Select Status</span>');
    }else{
        $.ajax({
            method:"POST",
            url:"subjects/addSubject",
            data:data,
            beforeSend:function(){
             $(".save_btn").attr('disabled','disabled');
             $(".save_btn").removeClass('btn-danger').addClass('btn-warning');
             $(".save_btn").html(cog + ' Saving......');   
            },
            success:function(data){
              if(data=="Success"){
                  $('#subject_name').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $('#status').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $(".save_btn").html(ok + ' Saved'); 
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-primary');
                  $("#addSubject")[0].reset();
                  window.location.href = "subjects/manage";
              }  else{
                   $(".save_btn").html(failed + ' Opps, try again');
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-danger');
                  $(".save_btn").removeAttr('disabled');
              }
            }
        })
    }
})
//add subject function
//add course function
$('.addCourse').click(function(){
    $("#costumModal20").modal('show');
//    $(".save_btn").attr('disabled','disabled');
});
$("#addCourse").submit(function(e){
    e.preventDefault();
    var data = $(this).serializeArray();
    var course_name = $('#course_name').val(); 
    var status = $("#status").val();
    var cog = '<i class="fas fa-sync fa-spin"></i>';
    var ok = '<i class="fas fa-check-square"></i>';
    var failed = '<i class="fas fa-exclamation-triangle"></i>';
    if(course_name == ""){
       $('#course_name').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'}); 
        $("#course_label").html('<span class="text-danger">Enter Course Name</span>');
    }else if(status == ""){
        $('#status').css({'border-color':' #FFC300','box-shadow':'0 0 0 .2rem #FFC300'});
        $("#status_label").html('<span class="text-danger">Select Status</span>');
    }else{
        $.ajax({
            method:"POST",
            url:"courses/addCourse",
            data:data,
            beforeSend:function(){
             $(".save_btn").attr('disabled','disabled');
             $(".save_btn").removeClass('btn-danger').addClass('btn-warning');
             $(".save_btn").html(cog + ' Saving......');   
            },
            success:function(data){
              if(data=="Success"){
                  $('#course_name').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $('#status').css({'border-color':' #13950e','box-shadow':'0 0 0 .2rem #13950e'});
                  $(".save_btn").html(ok + ' Saved'); 
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-primary');
                  $("#addCourse")[0].reset();
                  window.location.href = "courses/manage";
              }  else{
                   $(".save_btn").html(failed + ' Opps, try again');
                  $(".save_btn").removeClass('btn-danger btn-warning').addClass('btn-danger');
                  $(".save_btn").removeAttr('disabled');
              }
            }
        })
    }
})
//add course function
