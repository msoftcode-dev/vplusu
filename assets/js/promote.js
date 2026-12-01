$(document).ready(function(){
    $(".enableCheckBoxAndSubmitButton").change(function(){
       if($(this).prop("checked")){
           $(".enableCheckbox").fadeIn("slow");
           $("#transferRow").fadeIn("slow");
       }else{
           $(".enableCheckbox").fadeOut("slow");
           $("#transferRow").fadeOut("slow");
           //Course Set
           $(".CheckingCourse").prop("checked",false);
           var restName = $(".CoursePrint").data('course');
           $(".CoursePrint").html(restName);
           //year Set
           $(".CheckingYear").prop("checked",false);
           var restName = $(".YearPrint").data('year');
             $(".YearPrint").html(restName);
           //sess Set
           $(".CheckingSession").prop("checked",false);
           var sessName = $(".SessionPrint").data('sess');
            $(".SessionPrint").html(sessName);
           //sem set
           $(".CheckingSem").prop("checked",false);
           var semName = $(".SemPrint").data('sem');
           $(".SemPrint").html(semName);
           //subject set
           $(".CheckingSubjects").prop("checked",false);
           var subName = $(".SubjectPrint").data('subject');
            $(".SubjectPrint").html(subName);
       }
    });
      $(".CheckingCourse").change(function(){
        if($(this).prop("checked")){
 var courses = $(".ShowCourseViaData").data('coursa') ;
        $(".CoursePrint").html(courses);
            $("#CourseId").change(function(){
               if($(".CheckingSubjects").prop("checked")){
                   //ajax for change subject course wise
                   var courseID = $("#CourseId").val();
                   $.ajax({
                        method:"POST",
                        url:"student/getSubjectViaAjax",
                        data: "course_id="+courseID,
                        beforeSend: function() {
                        $(".spinner").fadeIn('slow');
                        },
                        success:function(data){
                            $(".SubjectPrint").html(data);
                            $(".spinner").fadeOut('slow');
                        } 
                   });
               }
            });
    }
    else{
        var restName = $(".CoursePrint").data('course');
        $(".CoursePrint").html(restName);
    }
   });
    $(".CheckingYear").change(function(){
        if($(this).prop("checked")){
            var Years = $(".ShowYearViaData").data('yeara');
            $(".YearPrint").html(Years);
            $("#YearId").change(function(){
                if($(".CheckingSem").prop("checked")){
                    var yearID = $("#YearId").val();
                    $.ajax({
                        method:"POST",
                        url:"student/getSemViaAjax",
                        data: "year_id="+yearID,
                        beforeSend: function() {
                        $(".spinner").fadeIn('slow');
                        },
                        success:function(data){
                            $("#SemId").html(data);
                            $(".spinner").fadeOut('slow');
                        } 
                   });
                }
            });
        }else{
             var restName = $(".YearPrint").data('year');
             $(".YearPrint").html(restName);
        }
    });
    $(".CheckingSem").change(function(){
        if($(this).prop("checked")){
            var semester = $('.ShowSemViaData').data('semester');
            $(".SemPrint").html(semester);
        }else{
            var semName = $(".SemPrint").data('sem');
           $(".SemPrint").html(semName);
        }
    });
    $(".CheckingSession").change(function(){
        if($(this).prop("checked")){
            var sess = $(".ShowSessionViaData").data('session');
            $(".SessionPrint").html(sess);
        }else{
            var sessName = $(".SessionPrint").data('sess');
            $(".SessionPrint").html(sessName);
        }
    });
    $(".CheckingSubjects").change(function(){
        if($(this).prop("checked")){
            var subjects = $(".ShowSubjectsViaData").data('subjects');
            $(".SubjectPrint").html(subjects);
        }else{
            var subName = $(".SubjectPrint").data('subject');
            $(".SubjectPrint").html(subName);
        }
    });
    
});