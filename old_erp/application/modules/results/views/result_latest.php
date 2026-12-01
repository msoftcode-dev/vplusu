<?php if($result->row()->result_type == "objective"){ ?>
    <div class="table-responsive">
    <table class="table table-striped">
       <thead>
           <tr>
               <th colspan="2"><?=$result->row()->student_name;?>'s Full Result(Objective)</th>
           </tr>
       </thead>
        <tbody>
            <tr class="bg-info">
                <th>Student Name</th>
                <td><?=$result->row()->student_name;?></td>
            </tr>
            <tr>
               <th>Roll No</th>
                <td><?=$result->row()->roll_no;?></td> 
            </tr>
            <tr>
               <th>Mobile No</th>
                <td><?=$result->row()->mobile_no;?></td> 
            </tr>
            <tr>
               <th>Stream</th>
                <td><?=ucfirst($result->row()->stream);?></td> 
            </tr>
            <tr>
               <th>Test Date</th>
                <td><?=$result->row()->test_date;?></td> 
            </tr>
<!--            physics-->
           <?php if($result->row()->phy != ""){ ?>
            <tr class="bg-success">
               <th>Physics</th>
                <td><?=$result->row()->phy;?></td> 
            </tr>
            <?php } if($result->row()->che != "") { ?>
<!--            chemistary-->
       <tr class="bg-warning">
               <th>Chemistry</th>
                <td><?=$result->row()->che;?></td> 
            </tr>
            <?php } if($result->row()->stream=="Medical"){ ?>
            <!--            Bio-->
             <?php if($result->row()->bio != ""){ ?>
       <tr class="bg-info">
               <th>Biology</th>
                <td><?=$result->row()->bio;?></td> 
            </tr>
            <?php } } elseif($result->row()->stream=="Non-Medical"){ ?>
             <?php if($result->row()->math != ""){ ?>
            <tr class="bg-danger">
               <th>Math</th>
                <td><?=$result->row()->math;?></td> 
            </tr>
            <?php } }else{ ?>
            
              <?php } ?>
<!--            totals-->
       <!--            chemistary-->
       <tr class="bg-success">
               <th>Total Score</th>
                <td><?=$result->row()->score;?>/<?=$result->row()->out_of;?></td> 
            </tr>
             <?php if($result->row()->phy != "" and $result->row()->che != "" and $result->row()->bio != ""){ ?>
            <tr>
               <th>Total Right Q.</th>
                <td><?=$result->row()->total_right;?></td> 
            </tr>
             <tr>
               <th>Total Wrong Q.</th>
                <td><?=$result->row()->total_wrong;?></td> 
            </tr>
             <tr>
               <th>Total Blank Q.</th>
                <td><?=$result->row()->total_blank;?></td> 
            </tr>
            <?php } elseif($result->row()->phy != "" and $result->row()->che != "" and $result->row()->math != "") { ?>
             <tr>
               <th>Total Right Q.</th>
                <td><?=$result->row()->total_right;?></td> 
            </tr>
             <tr>
               <th>Total Wrong Q.</th>
                <td><?=$result->row()->total_wrong;?></td> 
            </tr>
             <tr>
               <th>Total Blank Q.</th>
                <td><?=$result->row()->total_blank;?></td> 
            </tr>
              <?php } ?>
            <tr class="bg-warning text-gray-900">
               <th>Rank</th>
                <td><?=$result->row()->rank;?></td> 
            </tr>
        </tbody>
    </table>
</div>
<?php } else if($result->row()->result_type == "subjective"){ ?> 
    <div class="table-responsive">
    <table class="table table-striped">
       <thead>
           <tr>
               <th colspan="2"><?=$result->row()->student_name;?>'s Full Result(Subjective)</th>
           </tr>
       </thead>
        <tbody>
            <tr class="bg-primary text-white">
                <th>Student Name</th>
                <td><?=$result->row()->student_name;?></td>
            </tr>
            <tr>
               <th>Roll No</th>
                <td><?=$result->row()->roll_no;?></td> 
            </tr>
            <tr>
               <th>Class Name</th>
                <td><?=$result->row()->class_name;?></td> 
            </tr>
            <tr>
               <th>Test Date</th>
                <td><?=$result->row()->test_date;?></td> 
            </tr>
            <tr class="bg-success text-white">
               <th>Total Score</th>
                <td><?=$result->row()->score;?>/<?=$result->row()->out_of;?></td> 
            </tr>
            <tr>
               <th>Subject</th>
                <td><?=$result->row()->subject;?></td> 
            </tr>
            <tr class="bg-warning text-gray-900">
               <th>Rank</th>
                <td><?=$result->row()->rank;?></td> 
            </tr>
        </tbody>
    </table>
</div>
    
<?php }?>