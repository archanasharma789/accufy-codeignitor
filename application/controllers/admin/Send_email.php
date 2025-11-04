<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Send_email extends Home_Controller {

    public function __construct()
    {
        parent::__construct();

        // Only admin can access
        if (!is_admin()) {
            redirect(base_url());
        }
        
        // Load models and libraries
        $this->load->model('Admin_model');   // to get users
        $this->load->model('Email_model');   // to send emails
    }

    public function index()
    {
        $data = array();
        $data['main_page'] = 'Settings'; 
        $data['page_title'] = 'Send Email';
        $data['main_content'] = $this->load->view('admin/send_email_form', $data, TRUE);

        // Load master layout
        $this->load->view('admin/index', $data);
    }

    public function send()
    {
        $user_type = $this->input->post('user_type'); 
        $subject   = $this->input->post('subject');
        $message   = $this->input->post('message');

        // Send bulk email using Email_model
        $sent_count = $this->Email_model->send_bulk_users_email($user_type, $subject, $message);

        if($sent_count){
            $this->session->set_flashdata('success', "Emails sent successfully to {$sent_count} users!");
        } else {
            $this->session->set_flashdata('error', "No users found or email sending failed.");
        }

        redirect('admin/send_email');
    }
}
