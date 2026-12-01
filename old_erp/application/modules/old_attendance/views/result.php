 <div class="table-responsive">
       <?php if($table_data->num_rows()>0){ ?>
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
         <thead>
             <tr>
                 <th>#</th>                
                 <th>Student Name</th>
                 <th>Roll N0</th>
                 <th>Attendance Date</th>
                 <th>Status</th>
             </tr>
         </thead>
         <tbody>
            <?php $count = 1; ?>
             <?php foreach($table_data->result() as $key => $data): ?>
             <tr>
                <?php $student_name = $this->db->get_where('admission',['roll_no'=>$data->roll_no])->row()->student_name; ?>
                 <td><?=$count++;?></td>      
                 <td><?=$student_name;?></td>           
                 <td><?=$data->roll_no;?></td>
                 <td><?=$data->att_date;?></td>
                 <?php if($data->status == "P"){ $staus = "Persent"; $class = "success";}elseif($data->status == "A"){ $staus = "Absent";$class = "danger";}elseif($data->status == "L"){ $staus = "On Leave";$class = "warning";} ?>
                 <td><button type="button" class="btn btn-<?=$class;?>"><?=$staus;?></button></td>
<!--
                 <td colspan="2"><a href="javascript:void(0);" class="deleteResult" data-result="<?=$data->id;?>"><i class="fa fa-trash text-danger"></i></a>
                 </td>
-->
             </tr>
             <?php endforeach;?>
         </tbody>
          </table>
          <?php }else{ ?> 
          <tr>
              <td colspan="6"><h5 class="text-danger oswald">No Data Found !</h5></td>
          </tr>
          <?php } ?>
      </div>
      <script>
   $(document).ready(function(){
    $('#dataTable').DataTable({
        "aLengthMenu": [50],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
});
</script>