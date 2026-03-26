<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url','form']);
    }

    public function index()  { redirect('auth/login'); }

    public function login() {
        if($this->session->userdata('logged_in')) redirect('dashboard');

        if($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->get_by_username($username);
            if($user && password_verify($password, $user['password'])) {
                $this->session->set_userdata([
                    'logged_in' => TRUE,
                    'user_id'   => $user['id'],
                    'username'  => $user['username'],
                    'nama'      => $user['nama'],
                    'role'      => $user['role'],
                    'email'     => $user['email'],
                ]);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('auth/login');
            }
        }

        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
