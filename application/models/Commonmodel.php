<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Commonmodel extends CI_Model
{
    public function insert_record($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function update_record($table, $where, $data)
    {
        $this->db->where($where);
        return $this->db->update($table, $data);
    }

    public function get_records($table, $where = array(), $order_by = null, $order_dir = 'ASC')
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where);
        if ($order_by !== null) {
            $this->db->order_by($order_by, $order_dir);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function get_single_record($table, $where)
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        return $query->row();
    }
}
?>
