<div class="table-responsive">
    <table class="table table-striped">
       <thead>
           <tr>
               <th colspan="2"><?=$result->row()->student_name;?>'s Full Result</th>
           </tr>
       </thead>
        <tbody>
            <tr class="bg-info text-white">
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
               <th>Class Name</th>
                <td><?=$result->row()->class_name;?>th</td> 
            </tr>
            <tr>
               <th>Batch Name</th>
                <td><?=$result->row()->batch_name;?></td> 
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
            <tr class="bg-primary text-white">
               <th>Physics</th>
                <td><?=$result->row()->phy;?></td> 
            </tr>
            <tr>
               <th>Phy. Right Q.</th>
                <td><?=$result->row()->phy_right;?></td> 
            </tr>
             <tr>
               <th>Phy. Wrong Q.</th>
                <td><?=$result->row()->phy_wrong;?></td> 
            </tr>
             <tr>
               <th>Phy. Blank Q.</th>
                <td><?=$result->row()->phy_blank;?></td> 
            </tr>
            <?php } if($result->row()->che != "") { ?>
<!--            chemistary-->
       <tr class="bg-primary text-white">
               <th>Chemistry</th>
                <td><?=$result->row()->che;?></td> 
            </tr>
            <tr>
               <th>Che. Right Q.</th>
                <td><?=$result->row()->che_right;?></td> 
            </tr>
             <tr>
               <th>Che. Wrong Q.</th>
                <td><?=$result->row()->che_wrong;?></td> 
            </tr>
             <tr>
               <th>Che. Blank Q.</th>
                <td><?=$result->row()->che_blank;?></td> 
            </tr>
            <?php } if($result->row()->stream=="medical"){ ?>
            <!--            Bio-->
             <?php if($result->row()->bio != ""){ ?>
       <tr class="bg-primary text-white">
               <th>Biology</th>
                <td><?=$result->row()->bio;?></td> 
            </tr>
            <tr>
               <th>Bio. Right Q.</th>
                <td><?=$result->row()->bio_right;?></td> 
            </tr>
             <tr>
               <th>Bio. Wrong Q.</th>
                <td><?=$result->row()->bio_wrong;?></td> 
            </tr>
             <tr>
               <th>Bio. Blank Q.</th>
                <td><?=$result->row()->bio_blank;?></td> 
            </tr>
            <?php } } elseif($result->row()->stream=="non-medical"){ ?>
             <?php if($result->row()->math != ""){ ?>
            <tr class="bg-primary text-white">
               <th>Math</th>
                <td><?=$result->row()->math;?></td> 
            </tr>
            <tr>
               <th>Math. Right Q.</th>
                <td><?=$result->row()->math_right;?></td> 
            </tr>
             <tr>
               <th>Math. Wrong Q.</th>
                <td><?=$result->row()->math_wrong;?></td> 
            </tr>
             <tr>
               <th>Math. Blank Q.</th>
                <td><?=$result->row()->math_blank;?></td> 
            </tr>
            <?php } }else{ ?>
            
              <?php } ?>
<!--            totals-->
       <!--            chemistary-->
       <tr class="bg-success text-white">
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