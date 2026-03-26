<?php defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    protected $table = 'users';

    public function __construct() { parent::__construct(); $this->load->database(); }

    public function get_by_username($username) {
        return $this->db->where('username', $username)->or_where('email', $username)
            ->where('is_active', 1)->get($this->table)->row_array();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }

    public function get_all() {
        return $this->db->order_by('nama')->get($this->table)->result_array();
    }

    public function insert($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        if(isset($data['password']) && $data['password'])
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        else unset($data['password']);
        $this->db->where('id', $id)->update($this->table, $data);
    }
}
