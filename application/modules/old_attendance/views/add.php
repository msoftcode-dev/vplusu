<?= Modules::run('breadcrumb/breadCrumb') ?>
<div class="container-fluid">
    <div class="row">
<div class="col-md-12">
    <div class="card border-left-primary shadow h-100">
    <div class="card-header">
            <h5 class="m-0 font-weight-bold text-danger"><?=$heading;?></h5>
            <hr class="margin-05rem0">
            <p class="text-info margin-0">*please upload only csv file*</p>
             <div class="clearfix"></div>
        </div>	 
           <div class="card-body csv_result">
           <div class="row">
               <div class="col-md-4">
                   <div class="ImportCsvSet">
        <form  id="ImportCsvFIlesForResult" enctype="multipart/form-data">
       <div class="form-group" id="csvPos">
           <label for="Csv" class="z-black"> Import Attendance Data from CSV file</label>
            <input type="file" name="import_csv" id="import_csv" accept=".csv" required>
            <div class="layerCsv">
                <img src="img/csv.png" alt="">
            </div>
       </div>
       <div class="form-froup">
           <button type="submit" value="Submit" class="btn btn-danger" id="csvBtn">Upload Attendance</button>
       </div>
    </form>
    </div>
               </div>
               <div class="col-md-5">
                   <div class="notice-area">
                       <h5 class="text-danger oswald">* Before the upload attendance, please read this information carefully *</h5>
                       <ul class="list-group">
                          <li class="list-group-item"><a href="docs/sample_file.csv"> Download the sample csv file before the upload process</a></li>
                           <li class="list-group-item">Mantaine you CSV file and its title.</li>
                           <li class="list-group-item">Import CSV file title fields should be same as in sample file</li>                           
                       </ul>
                   </div>
               </div>
           </div>
           </div>
     </div>
</div>
    </div>
</div>
<script>
$(document).ready(function(){
   $("#getAttendance").submit(function(e){
       e.preventDefault();
       var form_data = $(this).serializeArray();
     $.ajax({
        method:"POST",
         url:"attendance/previewDetails",
         data:form_data,
         beforeSend:function(){
             $(".spinner").fadeIn('slow');
         },
         success:function(data){
             $(".spinner").fadeOut('slow');
             $(".printview").html(data);
         }
     });
   });
    $("#ImportCsvFIlesForResult").submit(function(e){
           e.preventDefault();
            $.ajax({
               method:"POST",
                url:"attendance/ImportCsvDataAttendance",
                data:new FormData(this),
                contentType:false,
                cache:false,
                processData:false,
                beforeSend:function(){
                  $(".spinner").fadeIn('slow'); 
                },
                success:function(data){
                    $(".spinner").fadeOut('slow'); 
                    if(data=="Attendance Reprot Imported Successfully"){
                        alert(data);
                         setTimeout(function(){
                               location.replace("attendance/manage");
                          }, 1000); 
                    }
                }
            });
        });
});
</script>