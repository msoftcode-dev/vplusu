<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Results extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('results_mdl');
            $this->load->module("group");
            $this->load->module("check");
            $this->load->module('timedate');
            $this->load->library('smssend');
            $this->load->library('pdf');
             if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
        }
        public function updateRollNo(){
            if(isset($_POST['id']) && isset($_POST['roll_no'])){
                $req['token'] = $this->security->get_csrf_hash();
                $id = $_POST['id'];
                $roll_no = $_POST['roll_no'];
                $data = ['roll_no'=>$roll_no];
                $this->db->where('id',$id);
                $q = $this->db->update("result_upload",$data);
                if($q == TRUE){
                    $req['msg'] = "Roll No Updated Successfully";
                }else{
                    $req['msg'] = "Server Error 403";
                }
                echo json_encode($req);
            }
        }
       public function viewStudentResult(){
            $user_permission = $this->group->permissions();
            if(!in_array('results', $user_permission))
            return redirect('dashboard','refresh');
            if(!empty($_POST['id'])){
               $id = $_POST['id'];
               $data['result'] = $this->db->get_where('result_upload',['id'=>$id]);
               $view['popup'] = $this->load->view('result_latest',$data,TRUE);
               $view['token'] = $this->security->get_csrf_hash();
               echo json_encode($view);
           }
       }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('results', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading']= "Manage Results";
            if(isset($_GET['test_date']) && isset($_GET['result_type'])){
                $test_date = $this->input->get('test_date');
                $stream = $this->input->get('stream');
                $result_type = $this->input->get('result_type');
                $data['test_date'] = $test_date;
                $data['stream'] = $stream;
                $data['result_type'] = $result_type;
                                    if($stream != ""){
                                        $this->db->where('stream',$stream);
                                    }
                $data['table_data'] = $this->db->get_where('result_upload',['test_date'=>$test_date,'result_type'=>$result_type]);
            }else{
                $data['test_date'] = "";
                $data['stream'] = "";
                $data['result_type'] = "";
                $data['table_data'] = "";
            }           
            $data['breadcrumb'] = array('Home' => 'erp','Manage Results'=>'','Upload Results'=>'results/upload_result');
             $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "results";
            $data['view_area'] = "view_latest";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
        function upload_result()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('results', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading']= "Upload All Classes Result here !";
            $data['breadcrumb'] = array('Home' => 'erp','Manage Results'=>'results/manage','Upload Result'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "results";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
            public function ImportCsvDataResult(){
            $this->load->library('csvimport');
            $view['token'] = $this->security->get_csrf_hash();   
            $file_data = $this->csvimport->get_array($_FILES["import_csv"]["tmp_name"]);
            $user_id = $this->session->userdata('id');       
            $create_date = date('Y-m-d');
            if(count($file_data)>0){
            foreach($file_data as $row){
                $test_type = $row['Test Type'];
                if($test_type == "Objective" || $test_type == "objective"){
                    if(isset($row['Stream']) && isset($row['Roll'])
                    && isset($row['Total']) && isset($row['Score']) && isset($row['Right']) && isset($row['Wrong']) &&
                    isset($row['Blank']) && isset($row['Rank']) && isset($row['C']) && isset($row['P']) && isset($row['B']) && isset($row['M']) && isset($row['DOE'])){
                        $stream = $row['Stream'];
                        if($stream=='Medical' || $stream=='Non-Medical'){
                        $data[] =  array(
                        // 'student_name' => trim($row["Name"]),
                        // 'mobile_no' => trim($row["Contact"]),
                        'stream' => trim($row["Stream"]),
                        'roll_no' => trim($row["Roll"]),
                        'out_of' => trim($row["Total"]),
                        'score' => trim($row["Score"]),
                        'total_right' => trim($row["Right"]),
                        'total_wrong' => trim($row["Wrong"]),
                        'total_blank' => trim($row["Blank"]),
                        'rank' => trim($row["Rank"]),
                        'che' => trim($row["C"]),
                        'phy' => trim($row["P"]),
                        'bio' => trim($row["B"]),
                        'math' => trim($row["M"]),
                        'test_date' => date("d-m-Y",strtotime(trim($row["DOE"]))),
                        'user_id' => $user_id,
                        'date_upload' => $create_date,
                        'result_type' => strtolower($test_type),
                        );
                        }
                        else{
                            $view['msg'] = "Stream not matched";
                            $data = "";
                        }
                    }else{
                        $view['msg'] = "CSV Sheel Column not Matched, Please correct column name as per in sample file";
                        $data = "";
                    }
                
                }else if($test_type == "Subjective" || $test_type == "subjective"){
                    if(isset($row['Roll']) && isset($row['Total Marks']) && isset($row['Obtained Marks'])&& isset($row['Class']) && isset($row['Rank']) && isset($row['Subject']) &&  isset($row['DOE'])){
                    $data[] =  array(
                        // 'student_name' => trim($row["Name"]),
                        'roll_no' => trim($row["Roll"]),
                        'out_of' => trim($row["Total Marks"]),
                        'score' => trim($row["Obtained Marks"]),
                        'class_name' => trim($row["Class"]),
                        'rank' => trim($row["Rank"]),
                        'subject' => trim($row["Subject"]),
                        'test_date' => date("d-m-Y",strtotime(trim($row["DOE"]))),
                        'user_id' => $user_id,
                        'date_upload' => $create_date,
                        'result_type' => strtolower($test_type),
                        );
                    }else{
                        $view['msg'] = "CSV Sheel Column not Matched, Please correct column name as per in sample file";
                        $data = "";
                    }
                }else{
                    $view['msg'] = "कृपया csv file के column नाम की जाँच करें, column के नाम sample file के समान होना चाहिए।";
                    $data = "";
                }
            }
            if($data != ""){
                $success = $this->db->insert_batch('result_upload',$data);
                $inserted_rows = $this->db->affected_rows();
                if(count($file_data) == $inserted_rows){
                    $view['msg'] = "Bulk Data of Student Result's Imported Successfully";
                }
            }
        }else{
            $view['msg'] = "File is empty.";
        }
        echo json_encode($view);
       }
    //         public function ImportCsvDataResult(){
    //         $this->load->library('csvimport');
    //         $file_data = $this->csvimport->get_array($_FILES["import_csv"]["tmp_name"]);
    //         $user_id = $this->session->userdata('id');            
    //         $create_date = date('Y-m-d');
    //         foreach($file_data as $row){
    //             $stream = $row['stream'];
    //             if($stream=='medical'){
    //             $data[] =  array(
    //             'student_name' => $row["student_name"],
    //             'test_date' => $row["test_date"],
    //             'batch_name' => $row["batch_name"],
    //             'class_name' => $row["class_name"],
    //             'mobile_no' => $row["mobile_no"],
    //             'stream' => $row["stream"],
    //             'roll_no' => $row["roll_no"],
    //             'phy' => $row["phy"],
    //             'phy_right' => $row["phy_right"],
    //             'phy_wrong' => $row["phy_wrong"],
    //             'phy_blank' => $row["phy_blank"],
    //             'che' => $row["che"],
    //             'che_right' => $row["che_right"],
    //             'che_wrong' => $row["che_wrong"],
    //             'che_blank' => $row["che_blank"],
    //             'bio' => $row["bio"],
    //             'bio_right' => $row["bio_right"],
    //             'bio_wrong' => $row["bio_wrong"],
    //             'bio_blank' => $row["bio_blank"],
    //             'out_of' => $row["out_of"],
    //             'score' => $row["score"],
    //             'total_right' => $row["total_right"],
    //             'total_wrong' => $row["total_wrong"],
    //             'total_blank' => $row["total_blank"],
    //             'rank' => $row["rank"],
    //             'user_id' => $user_id,
    //             'date_upload' => $create_date
    //             );
    //             //blank verification 
    //                 if($row['phy'] != ""){
    //                     $phy = "Phy ".$row['phy'].",";
    //                 }else{
    //                     $phy = "";
    //                 }if($row['che'] != ""){
    //                     $che =  "Che ".$row['che'].",";
    //                 }else{
    //                     $che = "";
    //                 }if($row['bio'] !=""){
    //                     $bio = "Bio ".$row['bio'].",";
    //                 }else{
    //                     $bio = "";
    //                 }
    //             //blank verification 
    //             $msg = "Dear Parent, ".$row['student_name']."'s, ".$row['stream']." Test Result - ". $phy . $che . $bio." Total Score-".$row['score'].", Rank ".$row['rank'].". for Detailed Visit: http://bit.ly/2TUIn6C";
    //             }
    //             elseif($stream=='non-medical'){
    //             $data[] =  array(
    //             'student_name' => $row["student_name"],
    //             'test_date' => $row["test_date"],
    //             'batch_name' => $row["batch_name"],
    //             'class_name' => $row["class_name"],
    //             'mobile_no' => $row["mobile_no"],
    //             'stream' => $row["stream"],
    //             'roll_no' => $row["roll_no"],
    //             'phy' => $row["phy"],
    //             'phy_right' => $row["phy_right"],
    //             'phy_wrong' => $row["phy_wrong"],
    //             'phy_blank' => $row["phy_blank"],
    //             'che' => $row["che"],
    //             'che_right' => $row["che_right"],
    //             'che_wrong' => $row["che_wrong"],
    //             'che_blank' => $row["che_blank"],
    //             'math' => $row["math"],
    //             'math_right' => $row["math_right"],
    //             'math_wrong' => $row["math_wrong"],
    //             'math_blank' => $row["math_blank"],
    //             'out_of' => $row["out_of"],
    //             'score' => $row["score"],
    //             'total_right' => $row["total_right"],
    //             'total_wrong' => $row["total_wrong"],
    //             'total_blank' => $row["total_blank"],
    //             'rank' => $row["rank"],
    //             'user_id' => $user_id,
    //             'date_upload' => $create_date
    //             );
    //              //blank verification 
    //                 if($row['phy'] != ""){
    //                     $phy = "Phy ".$row['phy'].",";
    //                 }else{
    //                     $phy = "";
    //                 }if($row['che'] != ""){
    //                     $che =  "Che ".$row['che'].",";
    //                 }else{
    //                     $che = "";
    //                 }if($row['math'] !=""){
    //                     $math = "Math ".$row['math'].",";
    //                 }else{
    //                     $math = "";
    //                 }
    //             //blank verification 
    //             $msg = "Dear Parent, ".$row['student_name']."'s, ".$row['stream']." Test Result - ".$phy . $che . $math." Total Score-".$row['score'].", Rank ".$row['rank'].". for Detailed Visit: http://bit.ly/2TUIn6C";
    //             }else{
    //                 echo "Fields are not matched";
    //             }
                
    //            $to = $row['mobile_no'];
    //            $this->smssend->send_sms($to,$msg);
    //         }
           
    //         $success = $this->db->insert_batch('result',$data);
    //         if($success==TRUE){
    //             echo "Bulk Data of Student Result's Imported Successfully";
    //         }
    //    }
        public function deleteResult(){
            if(isset($_POST['id'])){
                $view['token'] = $this->security->get_csrf_hash();
                $id = $_POST['id'];
                        $this->db->where('id',$id);
                $sql = $this->db->delete('result_upload');
                if($sql==TRUE){
                    $view['msg'] = "success";
                }else{
                    $view['msg'] = "Failed";
                }
                echo json_encode($view);
            }
        }
        public function delete_result_files(){
            if(isset($_POST['delete_all'])){
                $view['token'] = $this->security->get_csrf_hash();
                $count_row = count($_POST['delete_all']);
                $i =0;
                for($i=0;$i<$count_row; $i++){
                    $ids[] = $_POST['delete_all'][$i];
                }
                $delete_multi =  $this->delete_multiple($ids);
                $deleted_rows = $this->db->affected_rows();
                if($deleted_rows == $count_row){
                    $view['msg'] = "Done";
                }
                echo json_encode($view);
            }
        }
            function delete_multiple($id)
            {
            $this->db->where_in('id', $id);
            $this->db->delete('result_upload');
            }
       public function get($order_by)
       {
           $query = $this->results_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->results_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->results_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->results_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->results_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->results_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->results_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->results_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->results_mdl->get_max();
            return $max_id;
        }
        public function details_get_max()
        {
            $max_id = $this->results_mdl->details_get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->results_mdl->_custom_query($mysql_query);
            return $query;
        }
        function findage($dob)
        {
            date_default_timezone_set('Asia/Calcutta');
            $localtime = getdate();
            $today = $localtime['mday']."/".$localtime['mon']."/".$localtime['year'];
            $dob_a = explode("/", $dob);
            $today_a = explode("/", $today);
            $dob_d = $dob_a[0];$dob_m = $dob_a[1];$dob_y = $dob_a[2];
            $today_d = $today_a[0];$today_m = $today_a[1];$today_y = $today_a[2];
            $years = $today_y - $dob_y;
            $months = $today_m - $dob_m;
            if ($today_m.$today_d < $dob_m.$dob_d) 
            {
                $years--;
                $months = 12 + $today_m - $dob_m;
            }

            if ($today_d < $dob_d) 
            {
                $months--;
            }

            $firstMonths=array(1,3,5,7,8,10,12);
            $secondMonths=array(4,6,9,11);
            $thirdMonths=array(2);

            if($today_m - $dob_m == 1) 
            {
                if(in_array($dob_m, $firstMonths)) 
                {
                    array_push($firstMonths, 0);
                }
                elseif(in_array($dob_m, $secondMonths)) 
                {
                    array_push($secondMonths, 0);
                }elseif(in_array($dob_m, $thirdMonths)) 
                {
                    array_push($thirdMonths, 0);
                }
            }
            echo "$years years $months months";
        }
       function convert_number($number) {
        if (($number < 0) || ($number > 999999999)) {
            throw new Exception("Number is out of range");
        }
        $giga = floor($number / 1000000);
        // Millions (giga)
        $number -= $giga * 1000000;
        $kilo = floor($number / 1000);
        // Thousands (kilo)
        $number -= $kilo * 1000;
        $hecto = floor($number / 100);
        // Hundreds (hecto)
        $number -= $hecto * 100;
        $deca = floor($number / 10);
        // Tens (deca)
        $n = $number % 10;
        // Ones
        $result = "";
        if ($giga) {
            $result .= $this->convert_number($giga) .  "Million";
        }
        if ($kilo) {
            $result .= (empty($result) ? "" : " ") .$this->convert_number($kilo) . " Thousand";
        }
        if ($hecto) {
            $result .= (empty($result) ? "" : " ") .$this->convert_number($hecto) . " Hundred";
        }
        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", "Nineteen");
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", "Seventy", "Eigthy", "Ninety");
        if ($deca || $n) {
            if (!empty($result)) {
                $result .= " and ";
            }
            if ($deca < 2) {
                $result .= $ones[$deca * 10 + $n];
            } else {
                $result .= $tens[$deca];
                if ($n) {
                    $result .= "-" . $ones[$n];
                }
            }
        }
        if (empty($result)) {
            $result = "zero";
        }
        return $result;
    }
        public function getNum(){
            echo $this->convert_number(21252);
        }
	}












