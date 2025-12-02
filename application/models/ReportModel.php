<?php
class ReportModel extends CI_Model {
	
	var $column_order = array(null, 'id','name'); //set column field database for datatable orderable
	var $column_search = array('id','name'); //set column field database for datatable searchable 
	var $order = array('id' => 'asc'); // default order 
	var $table="(SELECT 
a.id,a.name,
(SELECT COUNT(*) FROM subdistrict WHERE province_id=a.id) as districts_count,
(select sum(b.bkbkec) from table_report1 as b where b.kdprovinsi = a.id) as bkbkec,
(select sum(b.skadakec) from table_report1 as b where b.kdprovinsi = a.id) as skadakec,
(select sum(b.sktdkkec) from table_report1 as b where b.kdprovinsi = a.id) as sktdkkec,
(select sum(b.hikec) from table_report1 as b where b.kdprovinsi = a.id) as hikec,
(select sum(b.nonhikec) from table_report1 as b where b.kdprovinsi = a.id) as nonhikec,
(select sum(b.paudkec) from table_report1 as b where b.kdprovinsi = a.id) as paudkec,
(select sum(b.lainkec) from table_report1 as b where b.kdprovinsi = a.id) as lainkec,
(select sum(b.kampungkbkec) from table_report1 as b where b.kdprovinsi = a.id) as kampungkbkec
FROM province a) a";
	
	var $table2="(SELECT 
a.id,a.name,
(SELECT COUNT(*) FROM subdistrict WHERE city_id=a.id) as districts_count,
(select sum(b.bkbkec) from table_report1 as b where b.kdkab = a.id) as bkbkec,
(select sum(b.skadakec) from table_report1 as b where b.kdkab = a.id) as skadakec,
(select sum(b.sktdkkec) from table_report1 as b where b.kdkab = a.id) as sktdkkec,
(select sum(b.hikec) from table_report1 as b where b.kdkab = a.id) as hikec,
(select sum(b.nonhikec) from table_report1 as b where b.kdkab = a.id) as nonhikec,
(select sum(b.paudkec) from table_report1 as b where b.kdkab = a.id) as paudkec,
(select sum(b.lainkec) from table_report1 as b where b.kdkab = a.id) as lainkec,
(select sum(b.kampungkbkec) from table_report1 as b where b.kdkab = a.id) as kampungkbkec,province_id
FROM city a ) a";

var $table3="(SELECT 
a.id,a.name,
(SELECT COUNT(*) FROM subdistrict WHERE city_id = a.id) as districts_count,
(select sum(b.bkbkec) from table_report1 as b where b.kdkec = a.id) as bkbkec,
(select sum(b.skadakec) from table_report1 as b where b.kdkec = a.id) as skadakec,
(select sum(b.sktdkkec) from table_report1 as b where b.kdkec = a.id) as sktdkkec,
(select sum(b.hikec) from table_report1 as b where b.kdkec = a.id) as hikec,
(select sum(b.nonhikec) from table_report1 as b where b.kdkec = a.id) as nonhikec,
(select sum(b.paudkec) from table_report1 as b where b.kdkec = a.id) as paudkec,
(select sum(b.lainkec) from table_report1 as b where b.kdkec = a.id) as lainkec,
(select sum(b.kampungkbkec) from table_report1 as b where b.kdkec = a.id) as kampungkbkec,city_id
FROM district a ) a";
	
	public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
	private function _get_datatables_query()
    {
        
       
	
        
        $this->db->from($this->table);
 
        $i = 0;
     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
	private function _get_datatables_queryr($id)
    {
        
       
	
        
        $this->db->from($this->table2." WHERE province_id='$id'");
 
        $i = 0;
     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
	private function _get_datatables_queryd($id)
    {
        
       
	
        
        $this->db->from($this->table3." WHERE city_id='$id'");
 
        $i = 0;
     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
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
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
	function get_datatablesr($id)
    {
        $this->_get_datatables_queryr($id);
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
	function get_datatablesd($id)
    {
        $this->_get_datatables_queryd($id);
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
	
	function count_filteredr($id)
    {
        $this->_get_datatables_queryr($id);
        $query = $this->db->get();
        return $query->num_rows();
    }
	function count_filteredd($id)
    {
        $this->_get_datatables_queryd($id);
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
	
	public function count_allr($id)
    {
        $this->db->from($this->table2." WHERE province_id='$id'");
        return $this->db->count_all_results();
    }
	public function count_alld($id)
    {
        $this->db->from($this->table3." WHERE city_id='$id'");
        return $this->db->count_all_results();
    }
}
