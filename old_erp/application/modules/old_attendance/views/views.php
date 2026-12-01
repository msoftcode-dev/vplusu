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
        <h4 class="m-0 font-weight-bold text-primary"><?=$heading;?></h4>
    </div>
      <div class="card-body">
     <form action="" method="post" id="fetchAttReport">
         <div class="row">
             <div class="col-md-4">
            <div class="form-group">
                <label for="dateofStart">Start Date</label>
                <input type="text" class="form-control dateReport form-control-date" placeholder="Attendance Start Date" name="fetch_date_start" value="" id="dateofStart" required>
            </div>
             </div>
             <div class="col-md-4">
                <div class="form-group">
                <label for="dateofEnd">End Date</label>
                <input type="text" class="form-control dateReport form-control-date" placeholder="Attendance End Date" name="fetch_date_end" value="" id="dateofEnd" required>
            </div>
             </div>
             <div class="col-md-4">
                  <button class="btn btn-success mt-32" type="submit" ><i class="fas fa-fw fa-filter"></i></button>
             </div>
         </div>
     </form>
     <div class="printReport">
         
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
<script>
$(document).ready(function(){
    $(".dateReport").datepicker({
   dateFormat:"dd-mm-yy", 
   changeMonth: true,
   changeYear: true
});
});

    $(document).ready(function(){
       $(".viewResult").click(function(){
           var id = $(this).data('student');        
               var data = {'id':id};
               $.ajax({
                   method:"POST",
                   url:"results/viewStudentResult",
                   data:data,
                   success:function(data){
                     $("#myResultModal").modal('show');
                     $("#printResult").html(data);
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