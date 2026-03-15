<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Blog extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        // check_and_setcookie();
    }

 public function add_blog()
    {
        $data['title'] = "Add Blog";
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        
        $this->template->load('adminpanel/blog', 'add_blog', $data);
    }
     public function save_blog()
    {
       $data = $this->input->post();
        $images = $_FILES['variant_image'];
        $upload_path = './assets/images/admin/product';
        $allowed_types = 'jpg|jpeg|png';
        if (!empty($images)) {
            foreach ($images['name'] as $key => $image_name){
                $_FILES['multi']['name'] = $image_name;
                $_FILES['multi']['type'] = $images['type'][$key];
                $_FILES['multi']['tmp_name'] = $images['tmp_name'][$key];
                $_FILES['multi']['error'] = $images['error'][$key];
                $_FILES['multi']['size'] = $images['size'][$key];
                $status = upload_file('multi', $upload_path, $allowed_types, time(), 3000);
                if ($status != '') {
                    $path[] = $status['path'];
                }
            }
      $data['image']=json_encode($path,true);

        }

        $result = $this->Master_model->save_blog($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/blog/view_blog');
        
        
       
    }

    public function view_blog(){
         $data['title'] = "View Staff";
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin' => 'Dashboard');
        $data['blog_list'] = $this->db->get_where('blog', array('status' => '1'))->result_array();
        $this->template->load('adminpanel/blog', 'view_blog', $data);
    }






}
?>