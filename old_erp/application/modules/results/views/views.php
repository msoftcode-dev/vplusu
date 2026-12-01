<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
<?php if(isset($flash)){echo $flash;}?>
<style>
    #myResultModal .modal-header {
	padding: 5px 15px 0 !important;
	border-bottom: none !important;
}
    #myResultModal .modal-content {
	border-radius: 0;
}
    #myResultModal .modal-body {
	padding: 0 20px !important;
}
     #myResultModal .table thead th {
	border-bottom: 1px solid #6d6d6d !important;
	border-top: none !important;
}
    </style>
<div class="card border-left-success shadow mb-4">
    <div class="card-header py-3">
        <h4 class="m-0 text-primary"><?=$heading;?></h4>
    </div>
      <div class="card-body">
      <div class="table-responsive">
       <?php if($table_data->num_rows()>0){ ?>
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
         <thead>
             <tr>
                 <th>#</th>                
                 <th>Name</th>
                 <th>ROLL NO</th>
                 <th>Mobile No</th>
                 <th>Class Name</th>
                 <th>STREAM</th>
                 <th>PHY</th>
                 <th>CHE</th>
                 <th>BIO/MATH</th>
                 <th>Total Marks</th>
                 <th>Rank</th>
                 <th>Test Date</th>
                 <th>Action</th>
             </tr>
         </thead>
         <tbody>
            <?php $count = 1; ?>
             <?php foreach($table_data->result() as $key => $data): ?>
             <tr>
                 <td><?=$count++;?></td>      
                 <td><?=$data->student_name;?></td>           
                 <td><?=$data->roll_no;?></td>
                 <td><?=$data->mobile_no;?></td>
                 <td><?=$data->class_name;?>th</td>
                 <td><?=ucfirst($data->stream);?></td>
                 <td><?=$data->phy;?></td>
                 <td><?=$data->che;?></td>
                 <?php if($data->stream == 'medical'){ $math_bio = $data->bio." (BIO)";}elseif($data->stream=='non-medical'){ $math_bio = $data->math." (MATH)";}else{ $math_bio = "";} ?>
                 <td><?=$math_bio;?></td>
                 <td><?=$data->score;?></td>
                 <td class="text-primary"><?=$data->rank;?></td>
                 <td><?=$data->test_date;?></td>
                 <td colspan="2"><a href="javascript:void(0);" class="deleteResult" data-result="<?=$data->id;?>"><i class="fa fa-trash text-danger"></i></a> &nbsp; &nbsp; 
                 <a href="javascript:void(0);" class="viewResult" data-student="<?=$data->id;?>"><i class="fa fa-eye text-primary"></i></a>
                 </td>
             </tr>
             <?php endforeach;?>
         </tbody>
          </table>
          <?php }else{ ?> 
          <h5 class="text-danger oswald">No Data Found !</h5>
          <?php } ?>
      </div>
    </div>
</div>
</div>
<!--modal for result-->
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="myResultModal">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" id="printResult">
        
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!--modal for result-->
<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>">
<script>
$(document).ready(function(){
      $("#att_date").datepicker({
          dateFormat:"dd-mm-yy"
      });
    
});
   $(document).ready(function(){
    $('#dataTable').DataTable({
        "aLengthMenu": [50],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
});
    $(document).ready(function(){
       $(".viewResult").click(function(){
           var id = $(this).data('student');        
               var data = {'id':id,csrf_token:$('input[name=csrf_token]').val()};
               $.ajax({
                   method:"POST",
                   url:"results/viewStudentResult",
                   data:data,
                   dataType:'json',
                   success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                     $("#myResultModal").modal('show');
                     $("#printResult").html(data.popup);
                   }
               });
       }); 
    });
     $(document).ready(function(){
       $(".deleteResult").click(function(){
           var id = $(this).data('result');
           if (confirm("Are you sure, want to delete this row ?")) {           
               var data = {'id':id};
               $.ajax({
                   method:"POST",
                   url:"results/deleteResult",
                   data:data,
                   success:function(data){
                       if(data=="success"){
                           setTimeout(function(){
                               location.replace("results/manage");
                          }, 100);
                       }else if(data=="Failed"){
                           alert('Opps ! Something went wrong');
                           setTimeout(function(){
                               location.replace("results/manage");
                          }, 500);
                       }
                   }
               })
         }
         return false;
       }); 
    });
</script>