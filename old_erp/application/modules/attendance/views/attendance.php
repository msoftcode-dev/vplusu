<?php 
// $std_id = array();
foreach($student->result() as $key => $std_data){
    $std_id[] = $std_data->id;
    
}
// $course = $this->db->get_where('courses',['id'=>$course_id])->row()->course_name;
$class_name = $this->db->get_where('class_name',['id'=>$class_id])->row()->class_name;
$batch_name = $this->db->get_where('batch_name',['id'=>$batch_id])->row()->batch_name;
$session = $this->db->get_where('sessions',['id'=>$session_id])->row()->sess_year;
$subject = $this->db->get_where('subject',['id'=>$subject_id])->row()->subject_name;
$bells = $this->db->get_where('erp_bells',['id'=>$bell_id])->row();
$user_id = $this->session->userdata('id');
$staff_id = $this->db->get_where('erp_admin',['status'=>1,'id'=>$user_id])->row()->linked_teacher_id;
$staff_name = $this->db->get_where('erp_staff',['status'=>1,'id'=>$staff_id])->row()->staff_name;
?>
<!-- <form id="takeAttendance"> -->
<?=form_open('',['id'=>'takeAttendance']); ?>
<div class="card-header bg-white border-radius-0" style="padding: .75rem 0;">
     <ul class="list-group">
         <li class="list-unstyled">Att. Date : <?=$att_date;?></li>
         <li class="list-unstyled">Class : <?=$class_name;?></li>
         <input type="hidden" name="classvalue" value="<?=$class_name;?>">
         <li class="list-unstyled">Subject : <?=$subject;?></li>
         <li class="list-unstyled" style="background:none"><input id="myInput" class="res_mrg_20 myInputs" type="text" placeholder="Filter Student roll no wise"></li>
     </ul>
 </div>
       <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>#</th>
                <th title='Student Name'>Name</th>
                <th>Roll No</th>
                <th><label for="" style="margin:0"><input type="checkbox" name="select_all" id="checkAllP"> Present</label> &nbsp;
                <label for="" style="margin:0"><input type="checkbox" name="select_all" id="checkAllA">Absent</label></th>
                
            </tr>
        </thead>
         
        <tbody id="myTable">
          
          
            <?php 
                      $this->db->where_in('id',$std_id);
                      $this->db->order_by('roll_no','ASC');
               $std = $this->db->get('admission'); $x = 1;?>
            <?php foreach($std->result() as $key => $students) : ?>
            <?php $time = strtotime($att_date); $date = date('Y\-m\-d',$time);?>
            <tr>
                <td><?=$x++;?></td>
                <td><?=$students->student_name;?>
                <input type="hidden" name="std_id[]" value="<?=$students->id;?>">
                <input type="hidden" name="mobile[]" value="<?=$students->parents_mobile;?>">
                <input type="hidden" name="student_name[]" value="<?=trim($students->student_name);?>">
                <input type="hidden" name="att_date" value="<?=$date;?>">
                <input type="hidden" name="user_id" value="<?=$user_id;?>">
                <input type="hidden" name="staff_id" value="<?=$staff_id;?>">
                <input type="hidden" name="bell_id" value="<?=$bell_id;?>">
                <input type="hidden" name="batch_id" value="<?=$batch_id;?>">
                <input type="hidden" name="class_id" value="<?=$class_id;?>">
                <input type="hidden" name="sess_id" value="<?=$session_id;?>">
                <input type="hidden" name="subject_id" value="<?=$subject_id;?>">
                </td>
                <td><?=$students->roll_no;?></td>
                <td><label for="Persent" style="margin:0"><input type="checkbox" name="att_mark[]" value="1" class="check_all"> Present</label> <label for="Absent" style="margin:0"><input type="checkbox" name="att_mark[]" value="0" class="absent_all"> Absent</label>
                </td>
            </tr>
            <?php endforeach; ?>
             <button type="submit" value="Submit" class="btn btn-danger btn-position"><i class="fas fa-fw fa-fingerprint fa-lg"></i></button>
           
        </tbody>
        
      </table>
</div>
 </form>
<script>
$(document).ready(function(){
    $('#checkAllP').change(function () {
        if($(this).prop('checked')){
	$(':checkbox').each(function () {
		$(".check_all").prop('checked', true);
	})
        }else{
            $(".check_all").prop('checked', false);
        }
});
    $('#checkAllA').change(function () {
        if($(this).prop('checked')){
	$(':checkbox').each(function () {
		$(".absent_all").prop('checked', true);
	})
        }else{
            $(".absent_all").prop('checked', false);
        }
});
    
});
    $(document).ready(function(){
       $("#takeAttendance").submit(function(e){
       e.preventDefault();
        var form_data = $(this).serializeArray();
        $.ajax({
           method:"POST",
            url:"attendance/TakeAttend",
            data:form_data,
            dataType:'json',
            beforeSend:function(){
                $("#beforeSend").attr('src','img/attendance.gif');
                $(".spinner").fadeIn('slow');
            },
            success:function(data){
                $('input[name=csrf_token]').val(data.token);
                if(data.msg=="Done"){
                    $(".printview").html("<h5 class='text-dark'>we are saving attendance details...please wait for 5 to 10 sec. !</h5>");
                    setTimeout(function(){
                    $(".spinner").fadeOut('slow');
                    $(".printview").html("<h4 class='text-success'>Today attendance Taken Successfully !</h4>");   
                    }, 8000);
                }else{
                    alert(data.msg);
                    $(".spinner").fadeOut('slow');
                }
            }
        });
    }); 
         $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
    });
</script>