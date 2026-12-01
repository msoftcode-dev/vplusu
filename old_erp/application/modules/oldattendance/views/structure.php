<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Structure Report</title>
    <base href="<?=base_url();?>">
    <link rel="touch-icon" sizes="76x76" href="img/ico.png">
	<link rel="icon" type="image/png" sizes="96x96" href="img/ico.png">
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <!-- Bootstrap core CSS     -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/print.css" rel="stylesheet" />
    <link href="assets/css/sb-admin-2.css" rel="stylesheet" />
</head>
<body>
   <div class="table-responsive">
    <table class="table table-bordered table-striped table-light" id="dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Roll No</th>
                <th>Class Name</th>
                <th>Paid</th>
                <th>Pending</th>
                <?php 
                $sql = $this->db->get('fee_structure');
                $sub_head = "";
                foreach($sql->result() as $key => $fee){
                    $sub_head .= $fee->fee_sub_head;
                } 
                ?>
                <th><?=$sub_head;?></th>
            </tr>
        </thead>
        <tbody>
         
         </tbody>
    </table>
</div>
</body>
</html>