<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Masterkey extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        // check_and_setcookie();
    }
     public function userlist()
    {
        $data['title'] = 'All Customer List';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['userlist'] = $this->Master_model->userlist_model('all');
        $data['role']=$this->session->role;
        $this->template->load('adminpanel/masterkey/userlist', 'user_list', $data);
    }
     public function userlistblock()
    {
        $data['title'] = 'All  Delete Customer List';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['userlist'] = $this->Master_model->userlistblock_model('all');
        $data['role']=$this->session->role;
        $this->template->load('adminpanel/masterkey/userlist', 'blockuserlist', $data);
    }
    public function category()
    {
        $data['title'] = 'Main Category';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['categorylist'] = $this->Master_model->getall_category(array('status' => '1'), 'all');
        $data['role']=$this->session->role;
        $this->template->load('adminpanel/masterkey/category', 'add_view', $data);
    }

    public function tags(){
        $data['title'] = 'Tags';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['tagslist'] = $this->Master_model->getall_tags(array('status' => '1'), 'all');
        $data['role']=$this->session->role;
        $this->template->load('adminpanel/masterkey/tags', 'add_view', $data);
    }

    public function savetags()
    {
        $data = $this->input->post();
        
        // insert it in database
        $result = $this->Master_model->save_tags($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Tags Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/tags');
    }

    public function edittags()
    {
        $editid = $this->uri->segment('4');
        if (!empty($editid)) {
            $data['title'] = 'Edit Tags';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['tagslist'] = $this->Master_model->getall_tags(array('status' => '1'), 'all');
            $data['onecategory'] = $this->Master_model->getall_tags(array('status' => '1', 'id' => $editid), 'single');
            $data['editid'] = $editid;
            $data['role']=$this->session->role;
            $this->template->load('adminpanel/masterkey/tags', 'edit_view', $data);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function updatetags()
    {
        $data = $this->input->post();
        $result = $this->Master_model->update_tags($data['name'], $data['editid']);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Tags Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/tags');
    }

    public function delete_tags()
    {
        $id = $this->input->post('id');
        $result = $this->Master_model->delete_tags($id);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Tags Deleted Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/tags');
    }

    public function supplier()
    {
        $data['title'] = "Add Supplier";
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['banklist']=$this->db->get_where('banks')->result_array();
        $data['statelist']=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
        $this->template->load('adminpanel/masterkey/supplier', 'add_supplier', $data);
    }
    public function designation()
    {
        $data['title'] = "Add Designation";
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['details'] = $this->Inv_model->getdata('designation');
        $this->template->load('adminpanel/masterkey/designation', 'add_desg', $data);
    }
    public function save_desg()
    {
        $data = $this->input->post();
        unset($data['add_desg']);
        $run = $this->db->insert('designation', $data);
        if ($run) {
            $this->session->set_flashdata('msg', "Added Succesfully");
        } else {
            $this->session->set_flashdata('err_msg', "ERROR");
        }
        redirect('/admin/masterkey/designation/');
    }

    public function supplier_list()
    {
        $data['title'] = "Supplier list";
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard/supplier');
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        $data['details'] = $this->Inv_model->selectbyquery('inventory_supplier',array('shop_id'=>$shop_id ,'status'=>'1'));
        $this->template->load('adminpanel/masterkey/supplier', 'supplier_list', $data);
    }
    public function ajax_getdistrict(){
        $state_id=$this->input->post('stateid');
        $alldistrict=$this->Master_model->getall_district(array('state_id'=>$state_id,'type'=>'district','status'=>'1'),'all');
        $district_option = array();
        $district_option ="<option value=''>-- Select District --</option>";
        if(!empty($alldistrict)){ 
            foreach($alldistrict as $district){
                $district_option .="<option value='".$district['id']."'>".$district['name']."</option>";
               }
            }
       
        echo json_encode($district_option);
        
    }
    public function location()
    {
        $data['title'] = 'Location';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        //echo PRE;print_r($data);die;
        $statelist = $this->Master_model->getall_state(array('type' =>'state'), 'all');
        $stateoption = array();
        $stateoption[''] = '-- Select State --';
        if (!empty($statelist)) {
            foreach ($statelist as $list) {
                $stateoption[$list['id']] = $list['name'];
            }
        }
        $data['stateoption'] = $stateoption;

        $districtoption = array();
        $districtoption[''] = '-- Select District --';
        $data['districtoption'] = $districtoption;

        $data['locationlist'] = $this->Master_model->getall_location(array('t1.status' => '1'), 'all');
        $data['locationoption'] = $data['locationlist'];
        //echo PRE;print_r($data);die;
        $this->template->load('adminpanel/masterkey/location', 'add_view', $data);
    }

    public function editlocation()
    {
        $editid = $this->uri->segment('4');
        if (!empty($editid)) {
            $data['title'] = 'Edit Location';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $locationlist = $this->Master_model->getall_area(array('status' => '1', 'parent_id' => '0'), 'all');
            $locationoption = array();
            $locationoption[''] = '-- Select State --';
            if (!empty($locationlist)) {
                foreach ($locationlist as $list) {
                    $locationoption[$list['id']] = $list['name'];
                }
            }
            $data['locationoption'] = $locationoption;
            $data['editid'] = $editid;
            $data['locationlist'] = $this->Master_model->getall_location(array('t1.status' => '1'), 'all');
            $data['onelocation'] = $this->Master_model->getall_location(array('t1.status' => '1', 't1.id' => $editid), 'single');;
            $this->template->load('adminpanel/masterkey/location', 'edit_view', $data);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function savelocation()
    {
        $data = $this->input->post();
        unset($data['save_location']);
        // insert it in database
        $result = $this->Master_model->save_location($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Location Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/location');
    }

    public function updatelocation()
    {
        $data = $this->input->post();
        unset($data['save_location']);
        $result = $this->Master_model->update_location($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Location Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/location');
    }
    public function ajax_getpincode(){
        $district_id=$this->input->post('districtid');
        $allpincode=$this->Master_model->getall_city(array('district_id'=>$district_id,'type'=>'city','status'=>'1'),'all');
        $pincode_option = array();
        $pincode_option ="<option value=''>-- Select pincode --</option>";
        if(!empty($allpincode)){ 
            foreach($allpincode as $pincode){
                $pincode_option .="<option value='".$pincode['id']."'>".$pincode['pincode']."</option>";
               }
            }
       
        echo json_encode($pincode_option);
        
    }
    public function savecategory()
    {
        $data = $this->input->post();
        unset($data['save_cat']);
        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('category', 'slug', $slug);
        
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/category';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        } else {
            $upload_path = FCPATH . 'assets/images/blank_cat.png';
            $time = time();
            $newnamepath = "assets/images/admin/category/$time.png";
            $newpath = FCPATH . "$newnamepath";
            $copied = copy($upload_path, $newpath);
            if ($copied) {
                $data['image_path'] = $newnamepath;
            }
        }
        $userid = $this->session->userdata('user');
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
        // insert it in database
        $result = $this->Master_model->save_category($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Category Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        // echo PRE;
        // print_r($data);die;
        redirect('admin/masterkey/category');
    }

    public function editcategory()
    {
        $editid = $this->uri->segment('4');
        if (!empty($editid)) {
            $data['title'] = 'Edit Main Category';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['onecategory'] = $this->Master_model->getall_category(array('id' => $editid, 'status' => '1'), 'single');
            $data['categorylist'] = $this->Master_model->getall_category(array('status' => '1'), 'all');
            $data['editid'] = $editid;
            $data['role']=$this->session->role;
            $this->template->load('adminpanel/masterkey/category', 'edit_view', $data);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }


    public function updatecategory()
    {
        $data = $this->input->post();
        unset($data['update_cat']);

        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('category', 'slug', $slug);
        

        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/category';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        }
        // insert it in database
        $result = $this->Master_model->update_category($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Category updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/category');
    }

    public function subcategory()

    {
        $data['title'] = 'Category';
        // $data['title'] = 'Sub Category';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['role']=$this->session->role;
        $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
        if (!empty($categorylist)) {
            foreach ($categorylist as $list) {
                $maincatoption[$list['id']] = $list['name'];
            }
        }
        // print_r($maincatoption); die;
        $data['catoption'] = $maincatoption;
        $data['categorylist'] = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.type' => 'simple'), 'all');
  
        $this->template->load('adminpanel/masterkey/subcategory', 'add_view', $data);
    }

    public function savesubcategory()
    {

        $data = $this->input->post();
        unset($data['save_cat']);

        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('subcategory', 'slug', $slug);
        

        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/subcategory';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        } else {
            $upload_path = FCPATH . 'assets/images/blank_cat.png';
            $time = time();
            $newnamepath = "assets/images/admin/subcategory/$time.png";
            $newpath = FCPATH . "$newnamepath";
            $copied = copy($upload_path, $newpath);
            if ($copied) {
                $data['image_path'] = $newnamepath;
            }
        }
        $userid = $this->session->userdata('user');
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
        $data['type'] = 'simple';
        // insert it in database
        $result = $this->Master_model->save_subcategory($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Category Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/subcategory');
    }

    public function editsubcategory()
    {

        $editid = $this->uri->segment('4');
        if (!empty($editid)) {
            $data['title'] = 'Edit  Category';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
            $maincatoption = array();
            $maincatoption[''] = '-- Select Main Category --';
            if (!empty($categorylist)) {
                foreach ($categorylist as $list) {
                    $maincatoption[$list['id']] = $list['name'];
                }
            }
            $data['role']=$this->session->role;
            $data['catoption'] = $maincatoption;
            $data['categorylist'] = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.type' => 'simple'), 'all');
            $data['onecategory'] = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.id' => $editid), 'single');
            $data['editid'] = $editid;
            $this->template->load('adminpanel/masterkey/subcategory', 'edit_view', $data);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function updatesubcategory()
    {
        $data = $this->input->post();
        unset($data['update_cat']);

        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('subcategory', 'slug', $slug);

        
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/subcategory';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        }
        $data['type'] = 'simple';
        // insert it in database
        $result = $this->Master_model->update_subcategory($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Category Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/subcategory');
    }
    public function ajax_getsubcategory()
    {
        $catid = $this->input->post('catid');
        $subcategorylist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $catid, 't1.status' => '1', 't1.type' => 'simple'), 'all');
        $subcatoption = '<option value="">-- Select Category --</option>';
        if (!empty($subcategorylist)) {
            foreach ($subcategorylist as $list) {
                $subcatoption .= "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
            }
        }
        echo json_encode($subcatoption);
    }
    public function lowcategory()
    {
        $data['title'] = 'Sub Category';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['role']=$this->session->role;
        $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');

        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
        if (!empty($categorylist)) {
            foreach ($categorylist as $list) {
                $maincatoption[$list['id']] = $list['name'];
            }
        }
        $categorylistt = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.type' => 'simple'), 'all');


        
        $category = array();
        $category[''] = '-- Select Category --';
        // if (!empty($categorylistt)) {
        //     foreach ($categorylistt as $list) {
                
        //         $category[$list['id']] = $list['name'];
        //     }
        // }
        $data['category']=$category;
        // print_r($category);die;
        $data['catoption'] = $maincatoption;
        $data['subcatoption'] = array('' => "-- Select Sub Category --");
        $data['categorylist'] = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1'), 'all');

        $this->template->load('adminpanel/masterkey/lowcategory', 'add_view', $data);
    }

    public function savelowcategory()
    {

        $data = $this->input->post();
        //echo 'PRE';print_r($data);die;
        unset($data['save_cat']);

        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('lowcategory', 'slug', $slug);
        

        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/lowcategory';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        } else {
            $upload_path = FCPATH . 'assets/images/blank_cat.png';
            $time = time();
            $newnamepath = "assets/images/admin/lowcategory/$time.png";
            $newpath = FCPATH . "$newnamepath";
            $copied = copy($upload_path, $newpath);
            if ($copied) {
                $data['image_path'] = $newnamepath;
            }
        }
        $userid = $this->session->userdata('user');
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
        // insert it in database
        $result = $this->Master_model->save_lowcategory($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Sub Category Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/lowcategory');
    }

    public function editlowcategory()
    {

        $editid = $this->uri->segment('4');
        $data['role']=$this->session->role;
        if (!empty($editid)) {
            $data['title'] = 'Edit Sub Category';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
            $maincatoption = array();
            $maincatoption[''] = '-- Select Main Category --';
            if (!empty($categorylist)) {
                foreach ($categorylist as $list) {
                    $maincatoption[$list['id']] = $list['name'];
                }
            }
            $data['catoption'] = $maincatoption;
            $subcategorylist = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.type' => 'simple'), 'all');
            $subcatoption = array();
            $subcatoption[''] = '-- Select Sub Category --';
            if (!empty($subcategorylist)) {
                foreach ($subcategorylist as $list) {
                    $subcatoption[$list['id']] = $list['name'];
                }
            }
            $data['subcatoption'] = $subcatoption;
            $data['categorylist'] = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1'), 'all');
            $data['onecategory'] = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1', 't1.id' => $editid), 'single');
            $data['editid'] = $editid;
            $this->template->load('adminpanel/masterkey/lowcategory', 'edit_view', $data);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function updatelowcategory()
    {
        $data = $this->input->post();
        unset($data['update_cat']);

        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('lowcategory', 'slug', $slug);

        
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/lowcategory';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        }
        //$data['type'] = 'simple';
        // insert it in database
        $result = $this->Master_model->update_lowcategory($data);
        //echo $this->db->last_query();die;
        if ($result == true) {
            $this->session->set_flashdata('msg', "Sub Category Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/lowcategory');
    }

    public function brand()
    {
        $data['title'] = 'Brand\'s';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['role']=$this->session->role;
        $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
        if (!empty($categorylist)) {
            foreach ($categorylist as $list) {
                $maincatoption[$list['id']] = $list['name'];
            }
        }
        $data['catoption'] = $maincatoption;
        $data['brandlist'] = $this->Master_model->getall_brand(array('t1.status' => '1'), 'all');
        $this->template->load('adminpanel/masterkey/brand', 'add_view', $data);
    }
    public function editbrand()
    {
        $editid = $this->uri->segment('4');
        if (!empty($editid)) {
            $data['title'] = 'Edit Brand';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
            $maincatoption = array();
            $maincatoption[''] = '-- Select Main Category --';
            if (!empty($categorylist)) {
                foreach ($categorylist as $list) {
                    $maincatoption[$list['id']] = $list['name'];
                }
            }
            $data['role']=$this->session->role;
            $data['catoption'] = $maincatoption;
            $data['editid'] = $editid;
            $data['categorylist'] = $this->Master_model->getall_brand(array('t1.status' => '1'), 'all');
            $data['onecategory'] = $this->Master_model->getall_brand(array('t1.status' => '1', 't1.id' => $editid), 'single');
            $this->template->load('adminpanel/masterkey/brand', 'edit_view', $data);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function savebrand()
    {
        $data = $this->input->post();
        unset($data['save_brand']);

        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('brand', 'slug', $slug);
        
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/brand';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time() . '_brand');
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        }
        // insert it in database
        $userid = $this->session->userdata('user');
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
        $result = $this->Master_model->save_brand($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Brand Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/brand');
    }

    public function updatebrand()
    {
        $data = $this->input->post();
        unset($data['save_brand']);
        $this->load->helper('slug');
        $slug = generate_slug($data['name']);
        $data['slug'] = verify_slug('brand', 'slug', $slug);
        
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/subcategory';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time() . '_flavor');
            if ($path != '') {
                $data['image_path'] = $path['path'];
            }
        }
        // insert it in database
        $result = $this->Master_model->update_brand($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Brand Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/brand');
    }
    public function add_supplier_op()
    {
        $data = $this->input->post();
        $role = $this->session->userdata('role');
        $userid = $this->session->userdata('user');
        $data['role'] = $role;
        unset($data['addsupplier']);
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];

        $insert = $this->db->insert('inventory_supplier', $data);
        if ($insert) {
            $this->session->set_flashdata('msg', "Supplier Added Successfully");
        } else {
            $this->session->set_flashdata('err_msg', "ERROR");
        }
        redirect('/admin/masterkey/supplier');
    }

    public function edit_supplier()
    {
        $id = $this->uri->segment(4);
        $data['title'] = "Edit Supplier";
        $data['banklist']=$this->db->get_where('banks')->result_array();
        $data['statelist']=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
        $data['details'] = $this->Inv_model->selectbyquery1('inventory_supplier', "`id`='$id'");
        $this->template->load('adminpanel/masterkey/supplier', 'edit_supplier', $data);
    }

    public function update_supplier()
    {
        $data = $this->input->post();
        $id = $this->uri->segment(4);
        $role = $this->session->userdata('role');
        $userid = $this->session->userdata('user');
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
        $data['role'] = $role;
        unset($data['update_supplier']);
        $run = $this->Inv_model->update('inventory_supplier', $data, "`id`='$id' AND `shop_id`='$data[shop_id]'");
        if ($run) {
            $this->session->set_flashdata('msg', "Updated Successfully");
        } else {
            $this->session->set_flashdata('err_msg', "ERROR");
        }
        redirect('/admin/masterkey/supplier_list/');
    }

    public function delete_status()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Master_model->delete_status($postdata);
            echo $status;
        } else {
            echo false;
        }
    }
    public function aprroved_review()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Master_model->aprroved_review($postdata);
            echo $status;
        } else {
            echo false;
        }
    }
    public function unblock_delete_status()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Master_model->unblock_delete_status($postdata);
            echo $status;
        } else {
            echo false;
        }
    }
    public function delete_userstatus()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Master_model->delete_userstatus($postdata);
            print_r($status);
            die;
            echo $status;
        } else {
            echo false;
        }
    }
    public function unblock_userstatus()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Master_model->unblock_userstatus($postdata);
            print_r($status);
            die;
            echo $status;
        } else {
            echo false;
        }
    }

    public function add_gst()
    {
        $data['title'] = "ADD GST RATE";
        $data['datatable'] = true;
        $data['details'] = $this->Master_model->getall_gstrate(array('status' => '1'), 'all');
        // $data['details'] = $this->Inv_model->getdata('gstrate');
        $this->template->load('adminpanel/masterkey/gst', 'gst_rate', $data);
    }

    public function add_uom()
    {
        $data['title'] = "Add Units";
        $data['datatable'] = true;
        $data['details'] = $this->Inv_model->getdata('uoms');
        $this->template->load('adminpanel/masterkey/uom', 'add_uoms', $data);
    }

    public function add_unit_op()
    {
        $data = $this->input->post();
        $data['unit_name'] = strtolower($data['unit_name']);
        unset($data['add_unit']);
        //print_r($data);
        $exist = $this->Inv_model->selectbyquery1('uoms', "`unit_name`='" . $data['unit_name'] . "'");
        if ($exist == false) {
            $run = $this->db->insert('uoms', $data);
            //echo $this->db->last_query();die;
            if ($run) {
                $this->session->set_flashdata('msg', 'Added Successfully');
            } else {
                $this->session->set_flashdata('err_msg', "Error");
            }
        } else {
            $this->session->set_flashdata('err_msg', "Unit-" . $data['unit_name'] . "- Already Exist");
        }
        redirect('/admin/masterkey/add_uom/');
    }

    public function add_gst_op()
    {
        $data = $this->input->post();
        unset($data['add_gst']);
        $run = $this->db->insert('inventory_gst', $data);

        //echo $this->db->last_query();
        if ($run) {
            $this->db->insert('gstrate', $data);
            $this->session->set_flashdata('msg', "Added Successfully");
        } else {
            $this->session->set_flashdata('err_msg', "Error");
        }
        redirect('/admin/masterkey/add_gst/');
    }

    public function edit_uom()
    {
        $id = $this->uri->segment(4);
        $data['title'] = "Edit Units";
        $data['select'] = $this->Inv_model->selectbyquery1('uoms', "`id`='$id'");
        //print_r($data);die;
        $this->template->load('adminpanel/masterkey/uom', 'edit_uoms', $data);
    }

    public function update_uom()
    {
        $id = $this->uri->segment(4);
        $data = $this->input->post();
        unset($data['update_unit']);
        $run = $this->db->update('uoms', $data, "`id`='$id'");
        if ($run) {
            $this->session->set_flashdata('msg', 'Updated Successfully');
        } else {
            $this->session->set_flashdata('err_msg', "Error");
        }
        redirect('/admin/masterkey/add_uom/');
    }
    public function attribute()
    {
        $data['title'] = 'Category Attributes';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['role']=$this->session->role;
        $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
        if (!empty($categorylist)) {
            foreach ($categorylist as $list) {
                $maincatoption[$list['id']] = $list['name'];
            }
        }
        // $categorylistt = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.type' => 'simple'), 'all');
        // $category = array();
        // $category[''] = '-- Select Main Category --';
        // if (!empty($categorylistt)) {
        //     foreach ($categorylistt as $list) {
                
        //         $category[$list['id']] = $list['name'];
        //     }
        // }
        $data['category']=$maincatoption;
        // $data['catoption'] = $maincatoption;
        $data['attributelist'] = $this->Master_model->getall_attributeup(array('t1.status' => '1'), 'all');
        $this->template->load('adminpanel/masterkey/attribute', 'add', $data);
    }
    public function save_attribute()
    {
        $data = $this->input->post();
        unset($data['save_cat']);
        $result = $this->Master_model->save_attribute($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Attribute Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/masterkey/attribute');
    }
    public function edit_attribute()
    {
        $editid = $this->uri->segment('4');
        if (!empty($editid)) {
            $data['title'] = 'Edit Category Attributes';
            $data['datatable'] = true;
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['oneattribute'] = $this->Master_model->getall_attribute(array('t1.status' => '1', 't1.id' => $editid), 'single');
            // print_r( $data['oneattribute']);die;
            $categorylist = $this->Master_model->getall_subcategoryup(array('status' => '1'), 'all');
            $maincatoption = array();
            $maincatoption[''] = '-- Select Main Category --';
            if (!empty($categorylist)) {
                foreach ($categorylist as $list) {
                    $maincatoption[$list['id']] = $list['name'];
                }
            }
            $data['catoption'] = $maincatoption;
            $data['attributelist'] = $this->Master_model->getall_attribute(array('t1.status' => '1'), 'all');
            $this->template->load('adminpanel/masterkey/attribute', 'edit', $data);
        } else {
            $this->session->set_flashdata('err_msg', "Not a Valid Attribute Id !!");
            redirect('admin/masterkey/attribute');
        }
    }
    public function update_attribute()
    {
        $data = $this->input->post();
        unset($data['save_cat']);

        // update it in database
        $result = $this->Master_model->update_attribute($data);
        if ($result == true) {
            $this->session->set_flashdata('msg', "Attribute Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }

        redirect('admin/masterkey/attribute');
    }
    public function ajax_checkpincode()
    {
      $pin = $this->input->post('pincode');
      $sql = $this->db->get_where('area', array('type'=>'city','pincode'=> $pin));
     
      if ($sql) {
        $rec = $sql->row_array();
        echo json_encode($rec, true);
      } else {
        echo "0";
      }
    }
    public function ajax_checkgstname($gst_name=false)
	{
		if ($this->input->post('gst_name')) {
			$gst_name = $this->input->post('gst_name');
		}
		$this->db->where('gst_name', $gst_name);
		$query = $this->db->get('inventory_gst')->num_rows();
        echo $this->db->last_query();die;
		if ($query > 0) {
            echo "true";
		} else {
            echo "false";
		}
	}
    public function ajax_checkgstrate($rate=false)
	{
		if ($this->input->post('rate')) {
			$rate = $this->input->post('rate');
		}
		$this->db->where('rate', $rate);
		$query = $this->db->get('inventory_gst')->num_rows();
		if ($query > 0) {
            echo "true";
		} else {
            echo "false";
		}
	}
    public function productpincode(){

         $data = $this->input->post();
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        $data['role'] = $this->session->role;
    }
    public function noticeclear(){
         $role = $this->input->get('role');
         $shop_id = $this->input->get('shop_id');

         $query= $this->db->delete('notice',array('role'=>$role,'shop_id'=>$shop_id));
         if($query == true){
            if ($role == 'shop') {

                redirect('admin/shop/shoplist');
                // code...
            }
            elseif ($role == 'customer') {
                redirect('admin/masterkey/userlist');
            }
            elseif ($role == 'stock') {
               redirect('admin/stock/stocklist');
            }
             elseif ($role == 'order') {
               redirect('admin/sales/orders');
            }
             elseif ($role == 'deliveryboy') {
               redirect('admin/staff/stafflist');
            }
            else{
                redirect('admin/');
            }

         }
       
    }
    public function giftoption()
    {
        $data['title'] = 'Main Giftoption';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['giftoption'] = $this->Master_model->getall_giftoption(array('status' => '1'), 'all');
        $data['role']=$this->session->role;
        $this->template->load('adminpanel/masterkey/giftoption', 'add_view', $data);
    }
    public function savegiftvoucher(){
        $data = $this->input->post(); 
        $coupon = "DAESYN%".$data['discount']."%";
        $data['couponcode'] = $coupon;
        $data['added_on'] = date('Y-m-d H:i:s');
        $data['expiry'] = date('Y-m-d',strtotime($data['added_on'].'+'.'+1month'));
        // echo PRE;
        // print_r($data['expiry']);die;
        $query = $this->db->insert('gift',$data);
        if($query == true){
             $this->session->set_flashdata('msg', "Gift Voucher Coupon Codes!");
             redirect('admin/masterkey/giftoption');

        }else{
            $this->session->set_flashdata('err_msg', "Gift Voucher Not Added!!");
             redirect('admin/masterkey/giftoption');

        }

    }
    public function giftcustomer(){
        $data['title'] = "Add Gift Customer";
        $data['datatable'] = true;
       
       $userlist = $this->db->get_where('customer_detail',array('status'=>1,'block_status'=>0))->result_array();
      
        foreach ($userlist as $key => $value) {
          $this->db->select('t1.*,sum(t1.order_total) as final_total,t2.name as custname,t2.mobile_no as custmobile,t2.email as custemail,t2.member,t2.member_id,t3.name as shopname,t3.mobile as shop_mobile,t3.email as shop_email,t3.gst_no as shop_gstno,t3.branch as bank_branch,t3.ifsc as bank_ifsc,t3.acc_no as bank_acc,t3.acc_name as bank_accname,t3.shop_address,t3.pincode as shop_pincode,t3.state_id,t3.district_id,t4.name as bank_name,t5.name as shop_state,t6.name as shop_district,t7.name as cust_state,t8.name as cust_district,t9.state_code as s_statecode,t10.state_code as c_statecode');
        $this->db->from('order as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->join('shopdetail as t3', 't1.shop_id = t3.id');
        $this->db->join('banks as t4', 't3.bank_id = t4.id');
        $this->db->join('area as t5', 't3.state_id = t5.id');
        $this->db->join('area as t6', 't3.district_id = t6.id');
        $this->db->join('area as t7', 't1.delivery_state = t7.id');
        $this->db->join('area as t8', 't1.delivery_district = t8.id');
        $this->db->join('area as t9', 't3.state_id = t9.id');
        $this->db->join('area as t10', 't1.delivery_state = t10.id');
         $this->db->group_by('t1.cust_id',$value['id']);
         $query = $this->db->get();
         $return = $query->result_array();
          
        }
        $data['userlist'] = $return;

        $cart_productdata = $this->Master_model->getall_productdata(array('t1.status' => '1','t1.publish_status'=>'1','t1.shop_id' =>1), 'all','',array(),array(),'',array());
       $data['productdata'] = $cart_productdata;
       $data['stafflist'] = $this->db->get_where('staff',array('status'=>'1','block'=>'1'))->result_array();
       $this->db->select('t1.*,sum(t1.order_total) as final_total,t2.name as custname,t2.mobile_no as custmobile,t2.email as custemail,t2.member,t2.member_id,t3.name as shopname,t3.mobile as shop_mobile,t3.email as shop_email,t3.gst_no as shop_gstno,t3.branch as bank_branch,t3.ifsc as bank_ifsc,t3.acc_no as bank_acc,t3.acc_name as bank_accname,t3.shop_address,t3.pincode as shop_pincode,t3.state_id,t3.district_id,t4.order_id,t4.order_no,t4.product_name,t4.price,t5.id,t5.path');
        $this->db->from('order as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->join('shopdetail as t3', 't1.shop_id = t3.id');
        $this->db->join('order_product as t4','t1.id = t4.order_id');
        $this->db->join('product as t5','t5.id = t4.pid');
        $this->db->group_by('t1.cust_id',$value['id']);
        $this->db->where('t1.admin_gift','Admin');
         $query1 = $this->db->get();
         $return1 = $query1->result_array();
         $data['giftcustomer'] = $return1;
        

        $this->template->load('adminpanel/masterkey/giftcustomer', 'giftcustomer', $data);

    }
    public function save_giftcustomer(){
        $data = $this->input->post();
        $orderno = 'ORDER-' . random_string('numeric', 8);
        $date = date('Y-m-d H:i:s');
        $deliveryrate = 0;
        $time = date('H:i:s');
         

        // echo PRE;
        // print_r($data);
         $cart_productdata = $this->Master_model->getall_productdata(array('t1.id' => $data['pid'],'t1.status' => '1','t1.publish_status'=>'1','t1.shop_id' =>1), 'single','',array(),array(),'',array());
         $orderfinal = $cart_productdata['online_price'];
         $productdata = $cart_productdata;
         
        $insertorder = array(
                    'cust_id' => $data['cust_id'], 'shop_id' => $data['shop_id'], 'order_no' => $orderno, 'delivery_rate' => $deliveryrate, 'delivery_date' =>'','delivery_time' =>'',
                    'delivery_address' => $data['delivery_address'], 'delivery_pincode' => $data['delivery_pincode'], 'delivery_type' => 'delivery','delivery_district' => $data['cust_district'], /*'delivery_zone' =>$pincode,*/
                    'delivery_state' => $data['cust_state'], 'delivery_mobileno' => $data['custmobile'], 'order_total' => $orderfinal,'delivery_status' => '1',
                    'payment_status' => '1', 'cur_time' => $time, 'added_on' => $date, 'admin_gift' => 'Admin'
                 );
                $order_insertstatus = $this->db->insert('order', $insertorder);
                $insert_id = $this->db->insert_id();
                $insertproduct = array(
                            'order_id' => $insert_id, 'order_no' => $orderno, 'cat_id' => $productdata['cat_id'], 'attr_id' => $productdata['attr_id'], 'attr_value' => $productdata['attr_value'],
                            'pid' => $productdata['id'], 'pcode' => $productdata['pcode'], 'product_name' => $productdata['product_name'],'pv' => $productdata['pv'],'rv' => $productdata['rv'],'profit' => $productdata['profit'],
                            'quantity' => '1', 'batch_no' => $productdata['batch_no'],'shop_id' =>$data['shop_id'],'price' => $productdata['online_price'],'mrp' => $productdata['mrp'], 'added_on' => $date
                        );

                        $product_insertstatus = $this->db->insert('order_product', $insertproduct);



        if($product_insertstatus == true && $order_insertstatus == true){
             $this->session->set_flashdata('msg', "Gift Transfer Successfully!");

     }else{
         $this->session->set_flashdata('err_msg', "Gift Transfer Failed!");
     }
     redirect('admin/masterkey/giftcustomer');
    }

   public function paymentmode(){
    $data['title'] = 'Payment methods';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['breadcrumb'] = array('admin/' => 'Dashboard');
    $data['pmethod'] = $this->db->get_where('paymentmethod')->result_array();
    $data['role']=$this->session->role;
    $this->template->load('adminpanel/masterkey/', 'paymentmode', $data);
   }

   public function changeactivestatus(){
    $pid = $this->input->post('id');
    $status = $this->input->post('status');
    echo $this->Master_model->update_pmodestatus($pid, $status);

   }

   public function deliveryfeeonamt(){
    $data['title'] = 'Delivery Free on Amount';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['breadcrumb'] = array('admin/' => 'Dashboard');
    $data['pmethod'] = $this->db->get_where('deliveryamt',array('id'=>1))->result_array();
    $data['role']=$this->session->role;
    $this->template->load('adminpanel/masterkey/', 'deliveryamt', $data);
   }

   public function deliverymsg(){
    $data['title'] = 'Delivery Within Message';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['breadcrumb'] = array('admin/' => 'Dashboard');
    $data['pmethod'] = $this->db->get_where('deliverywithin',array('id'=>1))->result_array();
    $data['role']=$this->session->role;
    $this->template->load('adminpanel/masterkey/', 'deliverymsg', $data);
   }

   public function updatedeliveryfreecharge(){
    $data=$this->input->post();
    $dataa['amount']=$data['amount'];
    $this->db->where(array('id'=>$data['id']));
    $res=$this->db->update('deliveryamt',$dataa);
    if($res){
        $this->session->set_flashdata('msg', "Amount Updated Successfully!");
    }else{
    $this->session->set_flashdata('err_msg', "Not Updated!");
    }
redirect('admin/masterkey/deliveryfeeonamt');
   }

   public function updatedeliverymsg(){
    $data=$this->input->post();
    $dataa['description']=$data['description'];
    $this->db->where(array('id'=>$data['id']));
    $res=$this->db->update('deliverywithin',$dataa);
    if($res){
        $this->session->set_flashdata('msg', "Delivery within message Updated Successfully!");
    }else{
    $this->session->set_flashdata('err_msg', "Not Updated!");
    }
redirect('admin/masterkey/deliverymsg');
   }
}
