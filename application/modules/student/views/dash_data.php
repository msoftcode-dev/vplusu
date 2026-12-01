<?php if($table_data->num_rows()>0): ?>
    <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
    <div class="table-responsive" id="actionOnFilter">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <th>#</th>
                <th>Student Name</th>
                <th>Father Name</th>
                <th>Roll No</th>
                <th>Course</th>
                <th>Contact No</th>
                <th>Admission Date</th>
                <th>Status</th>
                <th>Action</th>

            </thead>
            <tbody>
                     <?php $count = 1; 
                foreach($table_data->result() as $key=>$value): ?>
                <tr>
                    <td><?=$count++;?></td>                    
                    <td><?=$value->student_name; ?></td>
                    <?php if($value->gender=="male"){ $prf = "S/O Sh.";}else{ $prf = "D/O Sh."; } ?>
                    <td><?=$prf." ".$value->father_name; ?></td>
                    <td><?=$value->roll_no; ?></td>
                    <td><?php echo $course = $this->db->get_where('courses',['id'=>$value->course])->row()->course_name; ?></td>
                    <td><?=$value->parents_mobile; ?></td>
                    <td>
                        <?php $date = strtotime($value->admission_date);?>
                        <?php  $date_admit = date('jS M Y',$date);?>
                        <?=$date_admit;?>
                    </td>
                    <td><?php if($value->status==1){
                    echo '<button class="btn btn-success ">Enable</button>';
                    }else{
                    echo '<button class="btn btn-danger">Disable</button>';
                    } ?></td>
                    <td>                    
                    <a class="icon-containers viewDashDataStudent" href="javascript:void(0);" data-id="<?=$value->id;?>" data-course="<?=$value->course;?>">
                        <i class="fas fa-fw fa-eye"></i>
                    </a>
                    </td>
                </tr>
        <?php endforeach;?>
          </tbody>
        </table>

    </div>
    <?php else: ?>
          <h3 class="text-danger animated shake">Ooooops, No data found !</h3>
           <?php endif;?>

<script type="text/javascript">
$(document).ready(function(){
  $(".viewDashDataStudent").click(function(){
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
                $("#costumModalDashboard").modal('show');
                $(".printStudentRecord").html(data.popup);
                 $(".spinner").fadeOut('slow');
            }
        })
    });
});
</script>