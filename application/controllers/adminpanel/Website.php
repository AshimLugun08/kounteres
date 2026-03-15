<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Website extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    // checklogin();
  }
  public function save_venue()
  {
    $data = [
      'vendor_id'        => 1, // You can make this dynamic based on session later
      'venue_name'       => $this->input->post('venue_name'),
      'venue_type'       => $this->input->post('venue_type'),
      'base_price'       => $this->input->post('base_price'),
      'discounted_price' => $this->input->post('discounted_price'),
      'capacity'         => $this->input->post('capacity'),
      'address'          => $this->input->post('address'),
      'status'           => 1
    ];

    if ($this->Manage_model->insert_venue($data)) {
      redirect('adminpanel/manage/venue_list'); // Redirect to your list page
    } else {
      echo "Error saving venue!";
    }
  }
  public function categorygrid()
  {
    $data['title'] = 'Category Grid';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $subcategory = $this->Master_model->getall_subcategory(array('t1.status' => '1', 't1.type' => 'simple'), 'all');
    $data['categorylist'] = $subcategory;
    $this->template->load('adminpanel/website/grid', 'add', $data);
  }

  public function publish_categorygrid()
  {
    $pid = $this->input->post('id');
    $status = $this->input->post('status');
    echo $this->Master_model->update_publish_categorygrid($pid, $status);
  }

  public function publish_subcatproduct()
  {
    $pid = $this->input->post('id');
    $status = $this->input->post('status');
    echo $this->Master_model->update_publish_subcatproduct($pid, $status);
  }

  public function categorydesign()
  {
    $data['title'] = 'Category Front Page Design';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['select2'] = true;
    // $category = $this->Master_model->getall_category(array('status'=>'1'),'all');
    $category = $this->Master_model->getall_subcategoryup(array('status' => '1'), 'all');
    $data['categorylist'] = $category;
    $this->template->load('adminpanel/website/frontpage', 'add', $data);
  }
  public function add_offerarea()
  {
    $data['title'] = 'Offerarea Front Page Design';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['select2'] = true;
    $this->template->load('adminpanel/website/frontpage/', 'add_offerarea');
  }
  public function save_offerarea()
  {
    $data['title'] = 'Offerarea Front Page Design';
    $data = $this->input->post();
    $upload_path = './assets/images/admin/offerarea/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
    if ($_FILES['image']['name'] != '') {
      $upload_image = upload_file("image", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image'] = $upload_image['path'];
      }
    }
    if ($_FILES['image1']['name'] != '') {
      $upload_image = upload_file("image1", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image1'] = $upload_image['path'];
      }
    }
    if ($_FILES['image2']['name'] != '') {
      $upload_image = upload_file("image2", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image2'] = $upload_image['path'];
      }
    }
    if ($_FILES['image3']['name'] != '') {
      $upload_image = upload_file("image3", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image3'] = $upload_image['path'];
      }
    }

    $data['added_on'] = date('Y-m-d');
    $insertimg = $this->db->insert("offerarea", $data);
    if ($insertimg) {
      $this->session->set_flashdata('msg', "Image Added Successfully !!");
    } else {
      $this->session->set_flashdata('err_msg', "Image Not Added !!");
    }
    redirect('admin/website/offerarea');
  }
  public function offerarea()
  {
    $data['title'] = 'Offerarea Front Page Design';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['select2'] = true;
    $offerarea = $this->Master_model->getall_offer(array('status' => '1'), 'all');
    $data['offerarea'] = $offerarea;
    $this->template->load('adminpanel/website/frontpage', 'offerarea', $data);
  }
  public function editoffer()
  {
    $data['title'] = 'Edit Offer Front Page Design';
    $data['datatable'] = true;
    $data['switchery'] = true;
    $data['select2'] = true;
    if ($this->uri->segment('4')) {
      $offer_id = $this->uri->segment('4');
    }

    $data['oneoffer'] = $this->Master_model->getall_offerdata(array('sm_offerarea.id' => $offer_id, 'sm_offerarea.status' => '1'), 'single');
    $this->template->load('adminpanel/website/frontpage', 'edit', $data);
  }

  public function publish_catdesign()
  {
    $pid = $this->input->post('id');
    $status = $this->input->post('status');
    echo $this->Master_model->update_publish_catdesign($pid, $status);
  }

  public function catdesign_type()
  {
    $pid = $this->input->post('id');
    $design_type = $this->input->post('design_type');
    echo $this->Master_model->update_catdesign_type($pid, $design_type);
  }

  public function save_webdesign()
  {
    $postdata = $this->input->post();
    //print_r($postdata);
    $pid = $this->input->post('id');
    $design_type = $this->input->post('design_type');
    $publish_status = $this->input->post('publish_status');
    $subcat = $this->input->post('subcat');
    if (!empty($subcat)) {
      if ($design_type == 'show_five_subcat') {
        $subcat = array_chunk($subcat, 5, true);
      }
      if ($design_type == 'show_four_subcat') {
        $subcat = array_chunk($subcat, 4, true);
      }
      $return = $this->Master_model->update_catdesign_type($pid, $design_type, $subcat, $publish_status);
    } else {
      $return = $this->Master_model->update_catdesign_type($pid, $design_type, NULL, $publish_status);
    }
    if ($return) {
      $this->session->set_flashdata('msg', "Added Successfully");
    } else {
      $this->session->set_flashdata('err_msg', "Error");
    }
    redirect('admin/website/categorydesign');
  }
  public function updateoffer()
  {
    $data = $this->input->post();
    $id = $data['editid'];
    unset($data['editid']);
    $upload_path = './assets/images/admin/offerarea/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
    if ($_FILES['image']['name'] != '') {
      $upload_image = upload_file("image", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image'] = $upload_image['path'];
      }
    }
    if ($_FILES['image1']['name'] != '') {
      $upload_image = upload_file("image1", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image1'] = $upload_image['path'];
      }
    }
    if ($_FILES['image2']['name'] != '') {
      $upload_image = upload_file("image2", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image2'] = $upload_image['path'];
      }
    }
    if ($_FILES['image3']['name'] != '') {
      $upload_image = upload_file("image3", $upload_path, $allowed_types, time());
      if ($upload_image != '') {
        $data['image3'] = $upload_image['path'];
      }
    }


    $result = $this->Master_model->update_offerdetail($data, $id);
    if ($result == true) {
      $this->session->set_flashdata('msg', "Updated Successfully");
    } else {
      $this->session->set_flashdata('err_msg', " Not Updated Successfully");
    }

    redirect('admin/website/offerarea');
  }
  public function deleteoffer($id)
  {
    $result = $this->Master_model->delete_offer($id);
    if ($result) {
      $this->session->set_flashdata('msg', "Offer area Deleted Successfully !!");
    } else {
      $this->session->set_flashdata('msg', "Please Try Again !!");
    }
    redirect('admin/website/offerarea');
  }

  public function banner()
  {
    // checklogin();
    $data['title'] = "Add Banner";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    // $currentURL = current_url();
    // $active_url=str_replace(base_url(), "",$currentURL);
    // if ($this->session->role == 1) {
    //   $d = array('select_all');
    //   $actions = array('grant_action' => json_encode($d));
    // } else {
    //   $actions = $this->Master_model->getall_grantaction(array(), $active_url, 'single');
    // }
    // $data['actions'] = $actions;
    $data['result'] = $this->db->get_where('banner', array('status' => 1))->result_array();
    // print_r( $data['result']);die;
    $this->template->load('adminpanel/website/', 'banner', $data);
  }

  public function savebannerimage()
  {
    // checklogin();

    // checklogin();
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image['path']);die;
      if ($image != '') {
        $data['img'] = $image['path'];
        // $data['image'] = $image['path'];
      }
    }
    // $topic = "nAIfAIu";
    // // $tittle = $data['product_name'];
    // // $description = $data['description'];
    // $tittle = "Welcome to Naifi";
    // $description = "Thanking you for choosing us ! Visit Again! ";
    // $msg2 =  sendtoall($topic, $tittle, $description);
    $run = $this->Website_model->savebanner($data);
    if ($run) {
      $this->session->set_flashdata("msg", "Banner Image Added Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/banner');
  }

  public function updatebannerimage()
  {
    // checklogin();

    // checklogin();
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image);die;
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    // print_r($data);die;
    $run = $this->Website_model->updatebanner($data);
    if ($run) {
      $this->session->set_flashdata("msg", "Banner Image Updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/banner');
  }


  public function bannertwoapp()
  {
    // checklogin();
    $data['title'] = "Add App Banner two ";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    // $currentURL = current_url();
    // $active_url=str_replace(base_url(), "",$currentURL);
    // if ($this->session->role == 1) {
    //   $d = array('select_all');
    //   $actions = array('grant_action' => json_encode($d));
    // } else {
    //   $actions = $this->Master_model->getall_grantaction(array(), $active_url, 'single');
    // }
    // $data['actions'] = $actions;
    $data['result'] = $this->db->get_where('bannertwoapp', array('status' => 1))->result_array();
    // print_r( $data['result']);die;
    $this->template->load('adminpanel/website/', 'bannertwoapp', $data);
  }

  public function savebannertwoappimage()
  {
    // checklogin();

    // checklogin();
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image['path']);die;
      if ($image != '') {
        $data['img'] = $image['path'];
        // $data['image'] = $image['path'];
      }
    }
    // $topic = "nAIfAIu";
    // // $tittle = $data['product_name'];
    // // $description = $data['description'];
    // $tittle = "Welcome to Naifi";
    // $description = "Thanking you for choosing us ! Visit Again! ";
    // $msg2 =  sendtoall($topic, $tittle, $description);
    $run = $this->Website_model->savebannertwoapp($data);
    if ($run) {
      $this->session->set_flashdata("msg", "Banner Image Added Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/bannertwoapp');
  }

  public function updatebannertwoappimage()
  {
    // checklogin();

    // checklogin();
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image);die;
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    // print_r($data);die;
    $run = $this->Website_model->updatebannertwoapp($data);
    if ($run) {
      $this->session->set_flashdata("msg", "Banner Image Updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/bannertwoapp');
  }



  public function savecertificate()
  {
    // checklogin();
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image['path']);die;
      if ($image != '') {
        $data['img'] = $image['path'];
        // $data['image'] = $image['path'];
      }
    }
    // $topic = "nAIfAIu";
    // // $tittle = $data['product_name'];
    // // $description = $data['description'];
    // $tittle = "Welcome to Naifi";
    // $description = "Thanking you for choosing us ! Visit Again! ";
    // $msg2 =  sendtoall($topic, $tittle, $description);
    // $run = $this->Website_model->savebanner($data);
    $run = $this->db->insert('certificate', $data);
    if ($run) {
      $this->session->set_flashdata("msg", "Certificate Image Added Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/certificate');
  }

  public function updatecertificate()
  {
    // checklogin();

    // checklogin();
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image);die;
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    // print_r($data);die;
    $id = $data['id'];
    unset($data['id']);
    // $run = $this->Website_model->updatebanner($data);
    $run = $this->db->update('certificate', $data, array('id' => $id));
    if ($run) {
      $this->session->set_flashdata("msg", "Certificate Updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/certificate');
  }


  public function savevideo()
  {
    // checklogin();

    // checklogin();
    $data = $this->input->post();
    // print_r($data);die;
    // unset($data['savebannerimage']);
    // $upload_path = './assets/website/images/';
    // $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    // if ($_FILES['video']['name'] != '') {
    // 	$image = upload_file_large("video", $upload_path, $allowed_types, time());
    // 	// print_r($image['path']);die;
    // 	if ($image != '') {
    // 		$data['video'] = $image['path'];
    // 		// $data['image'] = $image['path'];
    // 	}
    // }
    if (!empty($_FILES['video']['name'])) {
      $video = $_FILES['video'];
      $videofn = $video['name'];   //fn indicate file name
      $videopath = $video['tmp_name'];
      $videoerror = $video['error'];
      if ($videoerror == 0) {
        $videofile = "/assets/website/images/" . $videofn;
        move_uploaded_file($videopath, $videofile);
      }
      // $topic = "nAIfAIu";
      // // $tittle = $data['product_name'];
      // // $description = $data['description'];
      // $tittle = "Welcome to Naifi";
      // $description = "Thanking you for choosing us ! Visit Again! ";
      // $msg2 =  sendtoall($topic, $tittle, $description);
      // $run = $this->Website_model->savebanner($data);
      $run = $this->db->insert('web_video', array('video' => $videofile));
      // echo $this->db->last_query();die;
      if ($run) {
        $this->session->set_flashdata("msg", "Video Added Successfully!!");
      } else {
        $this->session->set_flashdata("err_msg", "Not added");
      }
      redirect('admin/website/videos');
    } else {
      $this->session->set_flashdata("err_msg", "Not added");
      redirect('admin/website/videos');
    }
  }


  public function updatevideo()
  {


    // checklogin();
    $data = $this->input->post();
    // $upload_path = './assets/website/images/';
    // $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    // if ($_FILES['video']['name'] != '') {
    // 	$image = upload_file_large("video", $upload_path, $allowed_types, time());
    // 	// print_r($image['path']);die;
    // 	if ($image != '') {
    // 		$data['video'] = $image['path'];
    // 		// $data['image'] = $image['path'];
    // 	}
    // }
    if (!empty($_FILES['video']['name'])) {
      $upload_path = './assets/website/images/';
      $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP|mpeg|mp3|mp4|3gp';
      if ($_FILES['video']['name'] != '') {
        $image = upload_file_large("video", $upload_path, $allowed_types, time());
        // print_r($image['path']);die;
        if ($image != '') {
          $data['video'] = $image['path'];
          // $data['image'] = $image['path'];
        }
      }
      // $video = $_FILES['video'];
      // $videofn = $video['name'];   //fn indicate file name
      // $videopath = $video['tmp_name'];
      // $videoerror = $video['error'];
      // if ($videoerror == 0) {
      //   $videofile = "/assets/website/images/" . $videofn;
      //   move_uploaded_file($videopath, $videofile);
      // }
      if (!empty($data['video'])) {

        $run = $this->db->update('web_video', array('video' => $data['video']), array('id' => $data['id']));
        // echo $this->db->last_query();die;
        if ($run) {
          $this->session->set_flashdata("msg", "Video Updated Successfully!!");
        } else {
          $this->session->set_flashdata("err_msg", "Not updated");
        }
        redirect('admin/website/videos');
      } else {
        $this->session->set_flashdata("err_msg", "Not updated!");
        redirect('admin/website/videos');
      }
    }
  }

  public function updateshopimage()
  {
    $data = $this->input->post();
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['img']['name'] != '') {
      $image = upload_file("img", $upload_path, $allowed_types, time());
      // print_r($image);die;
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    $id = $data['id'];
    unset($data['id']);
    $res = $this->db->update('shopdetail', $data, array('id' => $id));
    if ($res) {
      $this->session->set_flashdata("msg", "Shop Image updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", "Not Updated!");
    }
    redirect('admin/shop/shoplist');
  }
  public function del_banner()
  {
    $data = $this->input->post();
    echo $data;
    // if (!empty($data['id'])) {
    $qry = $this->db->update('banner', array('status' => 0), array('id' => $data['id']));
    // $qry = $this->Website_model->del_banner($data['id']);
    if ($qry == true) {
      echo true;
    } else {
      echo false;
    }
    // }
  }
  public function del_bannertwoapp()
  {
    $data = $this->input->post();
    echo $data;
    // if (!empty($data['id'])) {
    $qry = $this->db->update('bannertwoapp', array('status' => 0), array('id' => $data['id']));
    // $qry = $this->Website_model->del_banner($data['id']);
    if ($qry == true) {
      echo true;
    } else {
      echo false;
    }
    // }
  }
  public function del_certificate()
  {
    $data = $this->input->post();
    if (!empty($data['id'])) {
      // $qry = $this->Website_model->del_banner($data['id']);
      $qry = $this->db->update('certificate', array('status' => 0), array('id' => $data['id']));
      if ($qry == true) {
        echo true;
      } else {
        echo false;
      }
    }
  }


  public function updatemessage()
  {
    $data = $this->input->post();
    if (!empty($data['id'])) {
      // $qry = $this->Website_model->del_banner($data['id']);
      $res = $this->db->update('message', array('description' => $data['description']), array('id' => $data['id']));
      if ($res) {
        $this->session->set_flashdata("msg", "Updated Successfully!!");
      } else {
        $this->session->set_flashdata("err_msg", "Not Updated!");
      }
      redirect('admin/website/messagefooter');
    }
  }

  public function videos()
  {
    // checklogin();
    $data['title'] = "Videos";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    // $currentURL = current_url();
    // $active_url=str_replace(base_url(), "",$currentURL);
    // if ($this->session->role == 1) {
    //   $d = array('select_all');
    //   $actions = array('grant_action' => json_encode($d));
    // } else {
    //   $actions = $this->Master_model->getall_grantaction(array(), $active_url, 'single');
    // }
    // $data['actions'] = $actions;
    $data['result'] = $this->db->get_where('web_video', array('status' => 1))->result_array();
    // print_r( $data['result']);die;
    $this->template->load('adminpanel/website/', 'video', $data);
  }

  public function certificate()
  {
    // checklogin();
    $data['title'] = "Certificate";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    // $currentURL = current_url();
    // $active_url=str_replace(base_url(), "",$currentURL);
    // if ($this->session->role == 1) {
    //   $d = array('select_all');
    //   $actions = array('grant_action' => json_encode($d));
    // } else {
    //   $actions = $this->Master_model->getall_grantaction(array(), $active_url, 'single');
    // }
    // $data['actions'] = $actions;
    $data['result'] = $this->db->get_where('certificate', array('status' => 1))->result_array();
    // print_r( $data['result']);die;
    $this->template->load('adminpanel/website/', 'certificate', $data);
  }

  public function messagefooter()
  {
    // checklogin();
    $data['title'] = "Add Message";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    $data['result'] = $this->db->get_where('message', array('status' => 1))->result_array();
    // print_r( $data['result']);die;
    $this->template->load('adminpanel/website/', 'message', $data);
  }



  public function servicetypeimage()
  {
    $data['title'] = "Service Type Image";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    $data['allservicetypeimg'] = $this->db->get_where('servicetypeimg', array('status' => 1))->result_array();
    // print_r( $data['result']);die;

    $this->template->load('adminpanel/website/frontpage/sectionimg', 'servicetypeimg', $data);
  }


  public function saveservicetypeimage()
  {
    $data = $this->input->post();
    unset($data['saveservicetype']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|webp|GIF|JPG|JPEG|PNG|PDF|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    $date['created_at'] = date('Y-m-d');
    $date['status'] = 1;

    //   echo "<pre>";
    // print_r($data);die;

    $run = $this->db->insert('servicetypeimg', $data);
    if ($run) {
      $this->session->set_flashdata("msg", " Image Added Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/servicetypeimage');
  }



  public function updateservicetypeimage()
  {
    $data = $this->input->post();
    unset($data['savebannerimage']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      // print_r($image);die;
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    // print_r($data);die;
    $id = $data['id'];
    unset($data['id']);
    // $run = $this->Website_model->updatebanner($data);
    $run = $this->db->update('servicetypeimg', $data, array('id' => $id));
    if ($run) {
      $this->session->set_flashdata("msg", "Updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/servicetypeimage');
  }


  public function del_servicetypeimage()
  {
    $data = $this->input->post();
    if (!empty($data['id'])) {
      //  $qry = $this->Website_model->del_banner($data['id']);
      $qry = $this->db->update('servicetypeimg', array('status' => 0), array('id' => $data['id']));
      if ($qry == true) {
        echo true;
      } else {
        echo false;
      }
    }
  }


  public function productcatimage()
  {
    $data['title'] = "Product Type Image";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    $data['allproducttypeimg'] = $this->db->get_where('productcatimg', array('status' => 1))->result_array();
    $this->template->load('adminpanel/website/frontpage/sectionimg', 'producttypeimg', $data);
  }

  public function saveproducttypeimage()
  {
    $data = $this->input->post();
    unset($data['saveproducttype']);
    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|webp|GIF|JPG|JPEG|PNG|PDF|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    $date['created_at'] = date('Y-m-d');
    $date['status'] = 1;
    $run = $this->db->insert('productcatimg', $data);
    if ($run) {
      $this->session->set_flashdata("msg", "Image Added Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/productcatimage');
  }

  public function updateproducttypeimage()
  {
    $data = $this->input->post();

    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      if ($image != '') {
        $data['img'] = $image['path'];
      }
    }
    $id = $data['id'];
    unset($data['id']);
    $run = $this->db->update('productcatimg', $data, array('id' => $id));
    if ($run) {
      $this->session->set_flashdata("msg", "Updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/servicetypeimage');
  }

  public function del_producttypeimage()
  {
    $data = $this->input->post();
    if (!empty($data['id'])) {
      //  $qry = $this->Website_model->del_banner($data['id']);
      $qry = $this->db->update('productcatimg', array('status' => 0), array('id' => $data['id']));
      if ($qry == true) {
        echo true;
      } else {
        echo false;
      }
    }
  }

  public function footerimg()
  {
    $data['title'] = "Footer Image";
    $data['datatable'] = true;
    $data['datatableexport'] = true;
    $data['footerimg'] = $this->db->get_where('footerimg', array('status' => 1))->result_array();
    $this->template->load('adminpanel/website/frontpage/sectionimg', 'footerimg', $data);
  }



  public function update_footerimg()
  {
    $data = $this->input->post();

    $upload_path = './assets/website/images/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF|webp|WEBP';
    if ($_FILES['image']['name'] != '') {
      $image = upload_file("image", $upload_path, $allowed_types, time());
      if ($image != '') {
        $dataa['footerimg'] = $image['path'];
      }
    }
    $id = $data['id'];
    unset($data['id']);
    $run = $this->db->update('footerimg', $dataa, array('id' => $id));
    if ($run) {
      $this->session->set_flashdata("msg", "Updated Successfully!!");
    } else {
      $this->session->set_flashdata("err_msg", $run);
    }
    redirect('adminpanel/website/footerimg');
  }
}
