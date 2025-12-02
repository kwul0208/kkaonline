<?php
class UserSintaModel extends CI_Model {
	
	var $table = "(SELECT a.*,b.name provinsi,DATE_FORMAT(a.created_at,'%d-%m-%Y %H:%i:%s') tglregister, DATE_FORMAT(a.last_login_date,'%d-%m-%Y %H:%i:%s') logindate FROM users a JOIN province b ON a.province_id=b.id) users";
    var $column_order = array(null, 'email','name','nohp','provinsi','tglregister','logindate','id'); //set column field database for datatable orderable
    var $column_search = array('id','email','name','nohp','provinsi','tglregister','logindate','id'); //set column field database for datatable searchable 
    var $order = array('name' => 'asc'); // default order 
	
	public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
	private function _get_datatables_query()
    {
        
        
        if ($this->session->userdata('authAdmin')=='Admin Provinsi') 
            $table = "(SELECT a.*,b.name provinsi,DATE_FORMAT(a.created_at,'%d-%m-%Y %H:%i:%s') tglregister,DATE_FORMAT(a.last_login_date,'%d-%m-%Y %H:%i:%s') logindate FROM users a JOIN province b ON a.province_id=b.id WHERE b.id='".$this->session->userdata('province_id')."') users";
            else{
                $sql2=" WHERE 1";
                if ($this->input->get('prop')!='') $sql2.=" AND b.id='".$this->input->get('prop')."'";
            $table = "(SELECT a.*,b.name provinsi,DATE_FORMAT(a.created_at,'%d-%m-%Y %H:%i:%s') tglregister,DATE_FORMAT(a.last_login_date,'%d-%m-%Y %H:%i:%s') logindate FROM users a JOIN province b ON a.province_id=b.id $sql2) users";    
            }
        
        $this->db->from($table);
 
        $i = 0;
     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_GET['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_GET['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_GET['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_GET['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_GET['length'] != -1)
        $this->db->limit($_GET['length'], $_GET['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}
