<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!----Fetch Scripts-->
    <?php $class_name = $this->db->get_where('class_name',['id'=>$record->class])->row()->class_name; ?>
    <?php $course_name = $this->db->get_where('courses',['id'=>$record->course])->row()->course_name; ?>
    <?php $state_name = $this->db->get_where('state',['id'=>$record->state])->row()->state_name; ?>
    <?php $session_year = $this->db->get_where('sessions',['id'=>$record->session])->row()->sess_year; 
    $settings = $this->db->get_where('settings',['id'=>1])->row();
    ?>
    <!----Fetch Scripts-->
    <title>Student <?=$record->student_name;?></title>
    <base href="<?=base_url();?>">
    <link rel="touch-icon" sizes="76x76" href="img/ico.png">
	<link rel="icon" type="image/png" sizes="96x96" href="img/ico.png">
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <!-- Bootstrap core CSS     -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/print.css" rel="stylesheet" />
</head>
<body>
    <page size="A4" clas="background_colored">
       <div class="header">
          <div class="row">
          <div class="col-md-4">
              <div class="text-div">
                  <p>Class : <?=$class_name;?></p>
                  <p>Roll No : <?=$record->roll_no;?></p>
                  <p class="l-p">(TO BE FILIED BY INSTITUTE)</p>
              </div>
          </div>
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
           <div class="col-md-5">
           <div class="title-div">               
           <h2 class="<?=$settings->font_title;?>"><?=$settings->print_title;?> <br> <span class="sub"><?=$settings->print_sub_title;?></span></h2>
           <p>SCO No-16, Near Esay Day, Huda Market Jind(Hr.)</p>
           </div>
           </div>
          </div>
       </div>
       <div class="page_body">
          <div class="row">
              <div class="col-md-12">
                  <h3 class="reg-title">REGISTRATION/ADMISSION FORM</h3>
              </div>
          </div>
          <div class="row">
              <div class="col-md-6">
                  <div class="appli-to">
                      <P class="pre-to">To,</P>
                      <P class="pre-inc"><?=$settings->print_subject;?></P>
                      <P class="pre-title"><?=$settings->print_title;?></P>
                  </div>
              </div>
              <div class="col-md-6">
                  <div class="img-cls">
                      <img src="images/<?=$record->img;?>" alt="<?=$record->student_name;?>">
                  </div>
              </div>
              <div class="col-md-12">
                  <div class="text-data">
                      <p>
                          <?=$settings->print_text;?>

                      </p>
                  </div>
              </div>
          </div>
           <div class="row">
               <div class="col-md-12">
                   <div class="table-responsive some_padding">
               <table class="table">
                   <tbody>
                       <tr>
                           <td colspan="2" class="text-center table-std-name">Name of the candidate : <?=$record->student_name;?> </td>
                       </tr>
                       <tr>
                           <td colspan="2">Father’s Name : <?=$record->father_name;?></td>
                       </tr>
                       <tr>
                           <td colspan="2">Mother’s Name : <?=$record->mother_name;?></td>
                       </tr>
                       <tr>
                           <td colspan="2">Category : <?=$record->category;?></td>
                       </tr>
                       <tr>
                           <td colspan="2">Permanent Residential Address : <?=$record->address;?></td>
                       </tr>
                       <tr>
                           <td colspan="2">City : <?=$record->city;?> | State :<?=$state_name;?> | Pincode : <?=$record->pincode;?></td>
                       </tr>
                       <tr>
                           <td colspan="2">Aadhar Card No : <?=wordwrap($record->aadhar_no,4,'-',true);?></td>
                       </tr>
                       <tr>
                           <td colspan="2">Mobile No : <?=$record->mobile_no;?></td>
                       </tr>
                     <tr>
                         <td>Father Mobile No : <?=$record->parents_mobile;?></td>
                         <td>Mother Mobile No : <?=$record->mother_mobile;?></td>
                     </tr>
                      <tr>
                          <td colspan="2">School Name & Address : <?=$record->school_name;?></td>
                      </tr>
                      <tr>
                          <td colspan="2">Courses Applied For : <?=$course_name;?></td>
                      </tr>
                       <tr>
                           <?php $subjects = $this->db->get_where('subject');  $subject_id = unserialize($record->subjects); ?>
                        <td colspan="2">
                           <h5 class="subject-h5">Subjects</h5>
                            <?php foreach($subjects->result() as $key=>$subs){
                             if(in_array($subs->id, $subject_id)){ echo "<span class='subjects'>".$subs->subject_name."</span>"; } 
                            } ?>
                        </td>
                       </tr>
                       <tr>
                           <th> Date :- <?=$record->admission_date;?></th>
                           <th class="text-right">Place :- Jind</th>
                       </tr>
                       <tr>
                           <th> Sign of Parents/Guardian  <br> <br> ...........................................................</th>
                           <th class="text-right">Sign. of Student <br> <br> .................................................</th>
                       </tr>
                   </tbody>
               </table>
           </div>
               </div>
           </div>
       </div>
       <footer class="footer">
                      <?php
date_default_timezone_set('Asia/Kolkata');
$currentTime = date( 'l jS \of F Y - h:i:s A', time () );
$currentTime;
?>
                       <p>Form Generated Date and Time <span class="text-danger"><?=$currentTime;?></span></p>
                   </footer>
                   
    </page>
</body>
</html>