<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud extends CI_Model
{
    //>>>>>>>>>>>>>>CREATING DATA>>>>>>>>>>>>>>>>>>
    public function add_data($table, $data){
		$this->db->insert($table, $data);
	}

    //>>>>>>>>>>>>>>>>>READING DATA>>>>>>>>>>>>>>>>>>>>>
    public function get_data($table, $clause=[],$ordre=null,$limit=null)
	{
        $this->db->order_by($ordre);
		$this->db->limit($limit);
        $this->db->where($clause);
        return $this->db->get($table)->result();
	}
	
	public function get_data_desc($table,$clause=[],$limit=null)
	{
		$this->db->order_by('id','DESC');
        $this->db->limit($limit);
        $this->db->where($clause);
        return $this->db->get($table)->result();
	}

	public function get_data_desc_by_field($table,$field,$clause=[])
	{
		$this->db->order_by($field,'DESC');
        $this->db->where($clause);
        return $this->db->get($table)->result();
	}


    //>>>>>>>>>>>>>>UPDATING DATA>>>>>>>>>>>>>>>>>>>>>>>>
    public function update_data($table, $clause, $data)
	{
		$this->db->where($clause);
		$this->db->update($table, $data);
	}

    //>>>>>>>>>>>>>>>>>>>DELETING DATA>>>>>>>>>>>>>>>>>>>
	public function delete_data($table, $clause)
	{
		$this->db->where($clause);
		$this->db->delete($table);
	}

	
    //>>>>>>>>>>>>>>>JOINING DATA>>>>>>>>>>>>>>>>>>>>>>>>>>
    public function join_data($table,$table2,$join,$order_by=null,$sens=null,$clause=[],$limit=null)
    {
        $this->db->select("*,".$table.'.id as id')
                 ->from($table)
                 ->join($table2,$join)
                 ->order_by($order_by,$sens)
                 ->limit($limit)
                 ->where($clause);

        return $this->db->get()->result();
    }
}  
