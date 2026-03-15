<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->helper('webmenu');
    // check_and_setcookie();
  }
public function productdetail()
  {
    $pid = $this->uri->segment('3');
    // $shop_data = $this->session->shop_session;
    $sess_shop_id = 1;
    $product = $this->Website_model->get_product(array('status' => '1', 'id' => $pid, 'publish_status' => '1'), 'single');
    $product_variants = $this->Website_model->getall_product_shopping(array('t1.id' => $pid, 't2.attr_primary' => '1', 't2.status' => '1', 't1.shop_id' => $sess_shop_id), 'single', '', array(), array('t1.id'), '', array());
    //echo PRE;print_r($product_variants);die; 
    //$productdetails=$this->Website_model->getall_product_shopping(array('md5(t1.id)'=>$pid,'t6.status'=>'1'),'all');
    //echo PRE; print_r($productdetails);
    $productdetaillist = $this->Website_model->getall_product_detail(array('prod_id' => $pid, 'status' => '1'), 'all');
    //print_r($productdetaillist);  die;
    $attrvalue_data = $this->Website_model->getall_attributevalue(array('status' => '1'), 'all');
    //print_r($attrvalue_data);die;
    if (!empty($product['product_name'])) {
      $data['title'] = 'Product';
      $data['breadcrumb'] = array('/' => 'Home', '0' => "$product[product_name]");
      $data['productdata'] = $product;
      $data['prodvariants'] = $product_variants;
      //$data['proddetail'] =$productdetails;
      $data['productdetail'] = $productdetaillist;
      $data['attrvaluedata'] = $attrvalue_data;
      $data['prod_img'] = $this->db->get_where('productimage', array('prod_id' => $pid, 'status' => '1'))->result_array();
      
      $this->load->view('website/top_section', $data);
      $this->load->view('website/productdescription',$data);
    } else {
      $this->session->set_flashdata('r_err_msg', "Product Not Available !!");
      redirect($_SERVER['HTTP_REFERER']);
    }
  }

}
