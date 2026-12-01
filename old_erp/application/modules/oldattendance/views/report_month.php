<div class="table-responsive">
       <h5 class="text-center">Report from <?=$start_date;?> to <?=$end_date;?></h5>
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead>
<tr>
    <th>#</th>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Class</th>
    <th>Batch</th>
    <th>Subject</th>
    <th>Total Lect.</th>
    <th>Present</th>
    <th>Absent</th>
</tr>
        </thead>         
        <tbody >
            <?php
             $x = 1;?>
             
            <?php foreach($report->result() as $key => $std_data) : ?>
            <?php
            $batch_name = $this->db->get_where('batch_name',['id'=>$std_data->batch_id])->row()->batch_name;
            $class_name = $this->db->get_where('class_name',['id'=>$std_data->class_id])->row()->class_name;
            $subject = $this->db->get_where('subject',['id'=>$std_data->subject_id])->row()->subject_name;
            $this->db->where('id',$std_data->std_id);
            $students = $this->db->get('admission');
            ?>
            <tr>
                <td><?=$x++;?></td>
                <td><?=$students->row()->student_name;?></td>
                <td><?=$students->row()->roll_no;?></td>
                <td><?=$class_name;?></td>
                <td><?=$batch_name;?></td>
                <td><?=$subject;?></td>
                 <?php 
                     $this->db->from('attendance');
                     $this->db->where('att_date >=',$start);
                     $this->db->where('att_date <=',$end);  
                     $this->db->where('subject_id',$subject_id); 
                     $this->db->where('std_id',$std_data->std_id); 
                     $this->db->where('sess_id',$sess_id); 
                     $this->db->where('staff_id',$staff_id);
                     $total = $this->db->get()->num_rows(); ?>
                <td><?=$total;?></td>
                <td><?php 
                    $p = $this->db->get_where('attendance',['att_mark'=>1, 'std_id'=>$std_data->std_id, 'subject_id'=>$subject_id,'sess_id'=>$sess_id,'staff_id'=>$staff_id,'att_date >='=>$start,'att_date <='=>$end])->num_rows(); echo "<b class='text-success'>".$p."</b>"; ?></td>
                <td><?php $a = $this->db->get_where('attendance',['att_mark'=>0, 'std_id'=>$std_data->std_id, 'subject_id'=>$subject_id,'sess_id'=>$sess_id,'staff_id'=>$staff_id,'att_date >='=>$start,'att_date <='=>$end])->num_rows(); echo  "<b class='text-danger'>".$a."</b>"; ?></td>
            </tr>
            <?php endforeach; ?>           
        </tbody>
         </table>
           </div>
           <script>
 $(document).ready(function() {
    $('#dataTable').DataTable( {
        "aLengthMenu": [50],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
} );
</script>