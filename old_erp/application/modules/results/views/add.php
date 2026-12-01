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
        <?=form_open('', ['id'=>'ImportCsvFIlesForResult','enctype'=>'multipart/form-data']); ?>
       <div class="form-group" id="csvPos">
           <label for="Csv" class="z-black"> Import Student Data via CSV File</label>
            <input type="file" name="import_csv" id="import_csv" accept=".csv" required>
            <div class="layerCsv">
                <img src="img/csv.png" alt="">
            </div>
       </div>
       <div class="form-froup">
           <button type="submit" value="Submit" class="btn btn-danger" id="csvBtn">Upload Result</button>
       </div>
    </form>
    </div>
               </div>
               <div class="col-md-5">
                   <div class="notice-area">
                       <h5 class="text-danger oswald">* Before the upload result, please read this information carefully *</h5>
                       <ul class="list-group">
                          <li class="list-group-item"><a href="docs/sample_file_for_result_upload.csv" > Download the sample csv file for Medical/Non-Medical Stream before the upload process</a></li>
                          <li class="list-group-item"><a href="docs/sample_subjective.csv" > Download the sample csv file for Subjective Result</a></li>
                          <!-- <li class="list-group-item"><a href="docs/non_medical_sample_result_file.csv"> Download the sample csv file for NON-MEDICAL Stream before the upload process</a></li> -->
                          <li class="list-group-item"><a href="docs/result_fields_formats_sample.xlsx"> Result fields formats sample file.</a></li>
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
         dataType:'json',
         beforeSend:function(){
             $(".spinner").fadeIn('slow');
         },
         success:function(data){
            $('input[name=csrf_token]').val(data.token);
             $(".spinner").fadeOut('slow');
             $(".printview").html(data.msg);
         }
     });
   });
    $("#ImportCsvFIlesForResult").submit(function(e){
           e.preventDefault();
            $.ajax({
               method:"POST",
                url:"results/ImportCsvDataResult",
                data:new FormData(this),
                contentType:false,
                cache:false,
                processData:false,
                dataType:'json',
                beforeSend:function(){
                  $(".spinner").fadeIn('slow'); 
                },
                success:function(data){
                    $('input[name=csrf_token]').val(data.token);
                    $(".spinner").fadeOut('slow'); 
                    if(data.msg=="Bulk Data of Student Result's Imported Successfully"){
                        alert(data.msg);
                         setTimeout(function(){
                               location.replace("results/manage");
                          }, 1000); 
                    }else{
                        alert(data.msg); 
                    }
                }
            });
        });
});
</script>