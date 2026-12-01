<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Account_mdl extends CI_Model{
        
        
		public function __construct()
		{
			parent::__construct();
		}
        public function get_table()
        {
            $table = "fee_received";
            return $table;
        }
        function student_pending_details($std_id,$fee_id){
            $this->db->select('student.*,batch.batch_name,course.course_name,admin.first_name,admin.last_name,pen_fee_get.*,cls_name.class_name');
            $this->db->from('admission as student');
            $this->db->join('batch_name as batch','student.batch = batch.id');
            $this->db->join('courses as course','student.course = course.id');
            $this->db->join('class_name as cls_name','student.class = cls_name.id');
            $this->db->join('pending_fee_collection as pen_fee_get','student.id = pen_fee_get.student_id');
            $this->db->join('erp_admin as admin','pen_fee_get.depositor = admin.id');
            $this->db->where('student.id',$std_id);
            $this->db->where('pen_fee_get.id',$fee_id);
            $this->db->group_by('student.id');
            return $this->db->get();
        }
        function student_details($std_id,$fee_id){
            $this->db->select('student.*,batch.batch_name,course.course_name,admin.first_name,admin.last_name,fee_get.*,cls_name.class_name');
            $this->db->from('admission as student');
            $this->db->join('batch_name as batch','student.batch = batch.id');
            $this->db->join('courses as course','student.course = course.id');
            $this->db->join('class_name as cls_name','student.class = cls_name.id');
            $this->db->join('fee_received as fee_get','student.id = fee_get.std_id');
            $this->db->join('erp_admin as admin','fee_get.taker_id = admin.id');
            $this->db->where('student.id',$std_id);
            $this->db->where('fee_get.id',$fee_id);
            $this->db->group_by('student.id');
            return $this->db->get();
        }
        function student_and_fee_details($std_id){
            $this->db->select('student.*,batch.batch_name,course.course_name');
            $this->db->from('admission as student');
            $this->db->join('batch_name as batch','student.batch = batch.id');
            $this->db->join('courses as course','student.course = course.id');
            $this->db->where('student.id',$std_id);
            $this->db->group_by('student.id');
            return $this->db->get();
        }
        // function student_and_fee_details($std_id,$session_year){
        //     $this->db->select('student.*,structure.structure_name,structure.fee_amount,structure.id as str_id,structure.fee_last_date,structure.fine_amount,structure.fee_session,batch.batch_name,course.course_name');
        //     $this->db->from('admission as student');
        //     $this->db->join('batch_name as batch','student.batch = batch.id');
        //     $this->db->join('courses as course','student.course = course.id');
        //     $this->db->join('erp_fee_structure as structure','(student.course = structure.course_id AND student.batch = structure.batch_id)');
        //     $this->db->where('student.id',$std_id);
        //     $this->db->where('structure.fee_session',$session_year);
        //     $this->db->group_by('student.id');
        //     return $this->db->get();
        // }
        function getStructureDetails(){
            $this->db->select('fee.*,batch.batch_name,course.course_name');
            $this->db->from('erp_fee_structure as fee');
            $this->db->join('batch_name as batch','fee.batch_id = batch.id');
            $this->db->join('courses as course','fee.course_id = course.id');
            $this->db->group_by('fee.id');
            return $this->db->get();
        }
        function getFeeDeetails(){
            $this->db->select('fee.*,std.roll_no,std.student_name,std.father_name,std.parents_mobile,course.course_name,batch.batch_name,admin.first_name,admin.last_name');
            $this->db->from('fee_received as fee');
            $this->db->join('admission as std','fee.std_id = std.id');
            // $this->db->join('erp_fee_structure as structure','fee.fee_str_id = structure.id');
            $this->db->join('courses as course','std.course = course.id');
            $this->db->join('batch_name as batch','std.batch = batch.id');
            $this->db->join('erp_admin as admin','fee.taker_id = admin.id');
            $this->db->group_by('fee.id');
            return $this->db->get();
        }
        public function get($order_by)
        {
            $table = $this->get_table();
            $this->db->order_by($order_by);
            $query = $this->db->get($table);
            return $query;
        }
        public function get_with_limit($limit, $offset, $order_by)
        {
            $table = $this->get_table();
            $this->db->limit($limit,$offset);
            $this->db->order_by($order_by);
            $query = $this->db->get($table);
            return $query;
        }
        public function get_where($id)
        {
            $table = $this->get_table();
            $this->db->where('id',$id);
            $query = $this->db->get($table);
            return $query; 
        }
        
       public function get_where_custom($col, $value)
       {
             $table = $this->get_table();
            $this->db->where($col, $value);
            $query = $this->db->get($table);
            return $query; 
       }
        public function _insert($data)
        {
            $table = $this->get_table();
            $this->db->insert($table,$data);
        }
        public function _update($id, $data)
        {
            $table = $this->get_table();
            $this->db->where('id',$id);
            $this->db->update($table,$data);
        }
        public function delete($id)
        {
            $table = $this->get_table();
            $this->db->where('id',$id);
            $this->db->delete($table);
        }
        public function count_where($column, $value)
        {
            $table = $this->get_table();
            $this->db->where($column, $value);
            $query = $this->db->get($table);
            $num_rows = $query->num_rows();
            return $num_rows;
            
        }
        public function count_all()
        {
            $table = $this->get_table();
            $query = $this->db->get($table);
            $num_rows = $query->num_rows();
            return $num_rows;
        }
        public function get_max()
        {
            $table = $this->get_table();
            $this->db->select_max('id');
            $query = $this->db->get($table);
            $row = $query->row();
            $id = $row->id;
            return $id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->db->query($mysql_query);
            return $query;
        }
}

















