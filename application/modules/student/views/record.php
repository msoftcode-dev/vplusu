<div class="row">
    <div class="col-md-6">
        <div class="table-responsive">
    <table class="table table-bordered table-striped table-light">
        <tbody>
            <tr>
                <th colspan="2">
                    <label for="">Student Picture</label>
                    <div class="std_record_pic">
                        <img src="images/<?=$record->img;?>" alt="">
                    </div>
                </th>
            </tr>
            <tr>
                <th colspan="2" class="text-primary text-center"> Personal Details</th>
            </tr>
            <tr>
                <th class="text-danger">Roll No</th>
                <td><?=$record->roll_no;?></td>
            </tr>
            <tr>
                <th class="text-danger">Registration No</th>
                <td><?=$record->reg_no;?></td>
            </tr>
            <tr>
                <th class="text-danger">Student Name</th>
                <td><?=$record->student_name;?></td>
            </tr>
            <tr>
                <th class="text-danger">Gender</th>
                <td><?=ucfirst($record->gender);?></td>
            </tr>
            <tr>
                <th class="text-danger">Father Name</th>
                <td><?=$record->father_name;?></td>
            </tr>
            <tr>
                <th class="text-danger">Mother Name</th>
                <td><?=$record->mother_name;?></td>
            </tr>
            <tr>
                <th class="text-danger">Caste/Category</th>
                <td><?=$record->category;?></td>
            </tr>
            <tr>
                <th class="text-danger">Date of Birth</th>
                <td>
                <?php $this->load->module('timedate'); ?>
                <?php $date_dob= strtotime($record->dob);?>
                <?php $dob = $this->timedate->get_nice_date($date_dob,'mini');?>
                <?=$dob;?>
                </td>
            </tr>
            <tr>
                <?php $this->load->module('student'); ?>
                        <?php  $roll = $record->id; $P = "1"; $A = "0";?>
                        <?php $att_p = $this->student->getAttViaRllNo($roll,$P);?>
                        <?php $att_a = $this->student->getAttViaRllNo($roll,$A);?>
                        <th class="text-danger">Attendance</th>
                        <td>
                            <?php 
                        if($att_p->num_rows() or $att_a->num_rows()){
                           echo  "<span class='text-success'>Persent:</span>".$att_p->num_rows().", <span class='text-danger'>Absent:</span>".$att_a->num_rows();
                        }else{
                            echo "NA";
                        }
                        ?>
                        </td>
            </tr>
            <tr>
                <th colspan="2" class="text-center text-primary">Annual Fee</th>
            </tr>
            <?php if(in_array('audit',$user_permission)): ?>
            <tr>
                <th class="text-danger">Update Annual Fee</th>
                <td contenteditable="true" id="annualFeeUpdate" data-id="<?=$record->id;?>"><?=$record->annual_fee;?></td>
            </tr>
            
            <tr>
                <td colspan="2" id="printFeeMsg"></td>
            </tr>
            <?php else: ?>
                <tr>
                <th class="text-danger">Annual Fee</th>
                <td><?=$record->annual_fee;?></td>
            </tr>
                <?php endif; ?>
                <?php 
                            $this->db->order_by('id','DESC');
                $otp_data = $this->db->get_where('otp_verfication',['mobile'=>$record->parents_mobile,'otp_time'=>date('Y-m-d')]);
                ?>
            <tr>
                <th>Last Genrated OTP</th>
                <td><?=$otp_data->num_rows() > 0 ? $otp_data->row()->otp : "N/A"; ?></td>
            </tr>
        </tbody>
    </table>
</div>
    </div>
    <div class="col-md-6">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-light">
                <tbody>
                     <tr>
                        <th colspan="2" class="text-primary text-center"> Communicational Details</th>
                    </tr>
                    <tr>
                        <th class="text-danger">Aadhar card no.</th>
                        <td><?=wordwrap($record->aadhar_no, 4, '-', true);?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Mobile no.</th>
                        <td><?=$record->mobile_no;?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Email ID</th>
                        <td><?=$record->email;?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Father's Mobile No</th>
                        <td><a href="tel:+91<?=$record->parents_mobile;?>"><?=$record->parents_mobile;?></a></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Mother's Mobile No</th>
                        <td><a href="tel:+91<?=$record->mother_mobile;?>"><?=$record->mother_mobile;?></a></td>
                    </tr>
                     <tr>
                        <th class="text-danger">Postal Address</th>
                        <?php $state = $this->db->get_where('state',['id'=>$record->state])->row()->state_name; ?>
                        <td><?=$record->address;?>, <?=$record->city;?>, <?=$state;?>, <?=$record->pincode;?></td>
                    </tr>
                    <tr>
                        <th class="text-primary text-center" colspan="2"> Academic Details</th>
                    </tr>
                    <tr>
                        <th class="text-danger">Admission Date</th>
                        <td>
                        <?php $this->load->module('timedate'); ?>
                        <?php $date_admit= strtotime($record->admission_date);?>
                        <?php $admit = $this->timedate->get_nice_date($date_admit,'mini');?>
                        <?=$admit;?>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-danger">Class</th>
                        <?php $class_id = $record->class;?>
                        <?php $class_name = $this->db->get_where('class_name',['id'=>$class_id])->row()->class_name; ?>
                        <td><?=$class_name;?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Batch Name</th>
                        <?php $batch_id = $record->batch;?>
                        <?php $batch_name = $this->db->get_where('batch_name',['id'=>$batch_id])->row()->batch_name; ?>
                        <td><?=$batch_name;?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Course Name</th>
                        <?php $course_id = $record->course;?>
                        <?php $course_name = $this->db->get_where('courses',['id'=>$course_id])->row()->course_name; ?>
                        <td><?=$course_name;?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Session Years</th>
                        <?php $session_id = $record->session;?>
                        <?php $session_name = $this->db->get_where('sessions',['id'=>$session_id])->row()->sess_year; ?>
                        <td><?=$session_name;?></td>
                    </tr>
                    <tr>
                        <th class="text-danger">Subjects</th>
                        <?php $subjects = $this->db->get_where('subject');  $subject_id = unserialize($record->subjects); ?>
                        <td>
                            <?php foreach($subjects->result() as $key=>$subs){
                             if(in_array($subs->id, $subject_id)){ echo $subs->subject_name."<br>"; } 
                            } ?>
                        </td>
                    </tr>
                    <tr>
                <th class="text-danger">School Name & Address</th>
                <td><?=$record->school_name;?></td>
            </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="print_btn">
            <a target="_blank" href="student/PrintPrevIewRecord/<?=$record->id;?>" class="btn btn-wd btn-fill btn-danger"><i class="fas fa-fw fa-print"></i> Print Record</a>
        </div>
    </div>
</div>
