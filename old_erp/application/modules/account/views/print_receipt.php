<?php $std_fee = $student_data->row(); 
 $settings = $this->db->get_where('settings',['id'=>1])->row();
 $received = $std_fee->received;
 $percentage = 118;
 $caluclatedRecieved = round($received*100/$percentage);
 $percentage_value = $received - $caluclatedRecieved;
 $this->load->module('account'); 
date_default_timezone_set('Asia/Kolkata');
$currentTime = date( 'l jS \of F Y - h:i:s A', time());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!----Fetch Scripts-->
    <title><?=$std_fee->student_name;?>_receipt_no_<?=$std_fee->receipt_no;?></title>
    <base href="<?=base_url();?>">
    <link rel="touch-icon" sizes="76x76" href="img/ico.png">
	<link rel="icon" type="image/png" sizes="96x96" href="img/ico.png">
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <!-- Bootstrap core CSS     -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/print.css" rel="stylesheet" />
</head>
<body class="fee_receipt" onload="window.print();">
    <page size="A5" clas="background_colored">
       <div class="header">
           <div class="top-filed">
           <div class="row">
               <div class="col-md-5">
                   <p>GST No. <?=$settings->gst_no;?></p>
               </div>
               <div class="col-md-5">
                   <p><span class="badge badge-dark">Receipt</span></p>
               </div>
               <div class="col-md-2">
                   <p>Office Copy</p>
               </div>
           </div>
           </div>
          <div class="row">
          <?php if($settings->main_logo != ""){
            $img = "images/".$settings->print_logo;
        }else{
            $img = "img/logo.png";
        } ?>
          <div class="col-md-3">
             <div class="logo-div">
                 <img src="<?=$img;?>" alt="<?=$settings->print_title;?>" style="width:<?=$settings->print_logo_width;?>px"> 
             </div>
          </div>
           <div class="col-md-8">
           <div class="title-div">               
           <h2 class="<?=$settings->font_title;?>"><?=$settings->print_title;?> <br> <span class="sub"><?=$settings->print_sub_title;?></span></h2>
           <p>SCO No-16, Near Esay Day, Huda Market Jind(Hr.)</p>
           </div>
           </div>
          </div>
       </div>
       <div class="bottom-header">
           <div class="row">
               <div class="col-md-6">
                   <p>Receipt No. <span class="receipt_no"><?=$std_fee->receipt_no;?></span></p>
               </div>
               <div class="col-md-6">
                   <p class="text-right">Date. <span class="receipt_no"><?=date('d-m-Y',strtotime($std_fee->deposit_date_manual));?></span></p>
               </div>
           </div>
       </div>
       <div class="page_body">
          <div class="student_details">
              <div class="row">
                  <div class="col-md-6">
                      <p class="studnet_col_1">Student Name - <span class="staudet_name"><?=$std_fee->student_name;?></span></p>
                  </div>
                  <div class="col-md-6">
                  <p class="studnet_col_1 text-right">Class - <span class="class_name"><?=$std_fee->class_name;?></span></p>
                  </div>
              </div>
              <div class="row">
                    <div class="col-md-6">
                        <p class="studnet_col_1">Father Name - <span class="father_name"><?=$std_fee->father_name;?></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="studnet_col_1 text-right">Batch - <span class="batch_name"><?=$std_fee->batch_name;?></span></p>
                    </div>
              </div>
          </div>
          <div class="fee_details_col">
              <div class="table-responsive">
                  <table class="table table-bordered">
                      <thead>
                          <tr>
                              <th class="text-center">#</th>
                              <th class="text-center">Course/Batch Details</th>
                              <th class="text-right">Fee Amount</th>
                          </tr>
                          <tbody>
                              <tr>
                                  <th class="text-center">1</th>
                                  <td class="text-center"><?=$std_fee->batch_name."/".$std_fee->course_name;?></td>
                                  <td class="text-right"><?=$std_fee->received-$percentage_value;?></td>
                              </tr>
                              <tr>
                                  <th class="text-center">2</th>
                                  <td class="text-center">SGST 9%</td>
                                  <td class="text-right"><?=$percentage_value/2;?></td>
                              </tr>
                              <tr>
                                  <th class="text-center">3</th>
                                  <td class="text-center">CGST 9%</td>
                                  <td class="text-right"><?=$percentage_value/2;?></td>
                              </tr>
                              <tr>
                                  <th class="text-center">4</th>
                                  <td class="text-center">Total Paid Amount</td>
                                  <td class="text-right paid_col"><?=$std_fee->received;?></td>
                              </tr>
                          </tbody>
                          <tfoot>
                              <tr>
                              <td class="text-center">Received Type: <span class="rec_type"><?=$std_fee->received_type;?></span></td>
                                  <td class="text-center">Payment Mode: <span class="pay_type"><?=$std_fee->payment_type;?></span></td>
                                  <td class="text-right">Amount in Words: <span class="rec_type"><?=$this->account->convert_number($std_fee->received);?></span></td>
                              </tr>
                              <tr>
                                  <td colspan="3" class="text-right">
                                      For <?=$settings->print_title;?>
                                      <br><br>
                                      authorized signatory
                                  </td>
                              </tr>
                          </tfoot>
                      </thead>
                  </table>
              </div>
          </div>
       </div>
       <footer class="footer">
           <p>Receipt Generated Date and Time <span class="text-danger"><?=$currentTime;?></span></p>
        </footer>
                   
    </page>
    <br>
    <page size="A5" clas="background_colored">
       <div class="header">
           <div class="top-filed">
           <div class="row">
               <div class="col-md-5">
                   <p>GST No. <?=$settings->gst_no;?></p>
               </div>
               <div class="col-md-5">
                   <p><span class="badge badge-dark">Receipt</span></p>
               </div>
               <div class="col-md-2">
                   <p>Student Copy</p>
               </div>
           </div>
           </div>
          <div class="row">
          <?php if($settings->main_logo != ""){
            $img = "images/".$settings->print_logo;
        }else{
            $img = "img/logo.png";
        } ?>
          <div class="col-md-3">
             <div class="logo-div">
                 <img src="<?=$img;?>" alt="<?=$settings->print_title;?>" style="width:<?=$settings->print_logo_width;?>px"> 
             </div>
          </div>
           <div class="col-md-8">
           <div class="title-div">               
           <h2 class="<?=$settings->font_title;?>"><?=$settings->print_title;?> <br> <span class="sub"><?=$settings->print_sub_title;?></span></h2>
           <p>SCO No-16, Near Esay Day, Huda Market Jind(Hr.)</p>
           </div>
           </div>
          </div>
       </div>
       <div class="bottom-header">
           <div class="row">
               <div class="col-md-6">
                   <p>Receipt No. <span class="receipt_no"><?=$std_fee->receipt_no;?></span></p>
               </div>
               <div class="col-md-6">
                   <p class="text-right">Date. <span class="receipt_no"><?=date('d-m-Y',strtotime($std_fee->deposit_date_manual));?></span></p>
               </div>
           </div>
       </div>
       <div class="page_body">
          <div class="student_details">
              <div class="row">
                  <div class="col-md-6">
                      <p class="studnet_col_1">Student Name - <span class="staudet_name"><?=$std_fee->student_name;?></span></p>
                  </div>
                  <div class="col-md-6">
                  <p class="studnet_col_1 text-right">Class - <span class="class_name"><?=$std_fee->class_name;?></span></p>
                  </div>
              </div>
              <div class="row">
                    <div class="col-md-6">
                        <p class="studnet_col_1">Father Name - <span class="father_name"><?=$std_fee->father_name;?></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="studnet_col_1 text-right">Batch - <span class="batch_name"><?=$std_fee->batch_name;?></span></p>
                    </div>
              </div>
          </div>
          <div class="fee_details_col">
              <div class="table-responsive">
                  <table class="table table-bordered">
                      <thead>
                          <tr>
                              <th class="text-center">#</th>
                              <th class="text-center">Course/Batch Details</th>
                              <th class="text-right">Fee Amount</th>
                          </tr>
                          <tbody>
                              <tr>
                                  <th class="text-center">1</th>
                                  <td class="text-center"><?=$std_fee->batch_name."/".$std_fee->course_name;?></td>
                                  <td class="text-right"><?=$std_fee->received-$percentage_value;?></td>
                              </tr>
                              <tr>
                                  <th class="text-center">2</th>
                                  <td class="text-center">SGST 9%</td>
                                  <td class="text-right"><?=$percentage_value/2;?></td>
                              </tr>
                              <tr>
                                  <th class="text-center">3</th>
                                  <td class="text-center">CGST 9%</td>
                                  <td class="text-right"><?=$percentage_value/2;?></td>
                              </tr>
                              <tr>
                                  <th class="text-center">4</th>
                                  <td class="text-center">Total Paid Amount</td>
                                  <td class="text-right paid_col"><?=$std_fee->received;?></td>
                              </tr>
                          </tbody>
                          <tfoot>
                              <tr>
                              <td class="text-center">Received Type: <span class="rec_type"><?=$std_fee->received_type;?></span></td>
                                  <td class="text-center">Payment Mode: <span class="pay_type"><?=$std_fee->payment_type;?></span></td>
                                  <td class="text-right">Amount in Words: <span class="rec_type"><?=$this->account->convert_number($std_fee->received);?></span></td>
                              </tr>
                              <tr>
                                  <td colspan="3" class="text-right">
                                      For <?=$settings->print_title;?>
                                      <br><br>
                                      authorized signatory
                                  </td>
                              </tr>
                          </tfoot>
                      </thead>
                  </table>
              </div>
          </div>
       </div>
       <footer class="footer">
           <p>Receipt Generated Date and Time <span class="text-danger"><?=$currentTime;?></span></p>
        </footer>
                   
    </page>
</body>
<script>
    window.onafterprint = function(){ window.close()};
    </script>
</html>