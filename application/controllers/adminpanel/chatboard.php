<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ChatBoard extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        // checklogin();
    }
    public function chat($id = false)
    {
        // echo PRE;
        // print_r($_SESSION);die;
        if($_SESSION['role'] == 1){
            if (isset($_SESSION['raw'])) {
            $cust_id = $_SESSION['raw'];
            $data['title'] = 'Support Board';
            $data['seo_title'] = 'Dress|Support Board';

            $this->db->where('sender_id', $id);
            $this->db->or_where('receiver_id', $id);
            $data['chat'] = $this->db->get('chats')->result_array();

            $data['id'] = $id;
            
            // $data['chat'] = $this->db->get_where('chats', array('sender_id' => $id))->result_array();
            $data['cust_id'] = $cust_id;
            $data['cust_name'] = $_SESSION['name'];
            $data['role'] = $_SESSION['role'];
            if ($this->input->post()) {
                $res = $this->input->post();
                if ($res['msg'] != '') {
                    $res['date'] = date('Y-m-d H:i:s');
                    $res['uname'] = $data['cust_name'];
                    $res['receiver_id'] = $id;  
                    unset($res['send']);
                    unset($res['submit']);
                    // echo PRE;
                    // print_r($res);die;
                    $this->db->insert('chats', $res);
                    // echo $this->db->last_query();
                    // die;
                }
            }
            $this->template->load('adminpanel/chatboard/', 'chat', $data);
        }

        }elseif ($_SESSION['role'] == 2) {
            if (isset($_SESSION['raw'])) {
            $cust_id = $_SESSION['raw'];
            $data['title'] = 'Support Board';
            $data['seo_title'] = 'Dress|Support Board';

            $this->db->where('sender_id', $cust_id);
            $this->db->or_where('receiver_id', $cust_id);
            $data['chat'] = $this->db->get('chats')->result_array();
            $data['id'] = $id;
            // $data['chat'] = $this->db->get_where('chats', array('sender_id' => $id))->result_array();
            $data['cust_id'] = $cust_id;
            $data['cust_name'] = $_SESSION['name'];
            $data['role'] = $_SESSION['role'];
            if ($this->input->post()) {
                $res = $this->input->post();
                if ($res['msg'] != '') {
                    $res['date'] = date('Y-m-d H:i:s');
                    $res['uname'] = $data['cust_name'];
                    $res['sender_id'] = $cust_id;
                    unset($res['send']);
                    unset($res['submit']);
                    // echo PRE;
                    // print_r($res);die;
                    $this->db->insert('chats', $res);
                    // echo $this->db->last_query();
                    // die;
                }
            }
            $this->template->load('adminpanel/chatboard/', 'chat', $data);
        }
            // code...
        }
    }
    public function chat_list()
    {
        $data['title'] = 'Chat List';
        $data['datatable'] = true;
        $data['switchery'] = true;
        if($_SESSION['role'] == 1){
        $this->db->select('*');
        $this->db->group_by('uname');
        $this->db->order_by('id', 'ASC');

        $data['chat'] = $this->db->get('chats')->result_array();

        }elseif ($_SESSION['role'] == 2) {
            $this->db->select('*');
        $this->db->group_by('uname');
        $this->db->order_by('id', 'ASC');
        $this->db->where('sender_id',$_SESSION['raw']);
        $data['chat'] = $this->db->get('chats')->result_array();
        // echo PRE;
        // print_r($data['chat']);die;
           
        }
        
        // echo PRE;
        // print_r($data['chat']);die;
        // echo $this->db->last_query();die;
        $this->template->load('adminpanel/chatboard/', 'chat_list', $data);
    }
}
