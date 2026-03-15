<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Website extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->helper('webmenu');
    check_and_setcookie();
  }
   public function lowcategory_view()
  {
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];
    $slug = $this->uri->segment('2');
    $lowcategory_data = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't1.slug' => $slug), 'single');
    // echo PRE; print_r($lowcategory_data);   
    if (empty($lowcategory_data)) {
      redirect('/');
    }
    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.lowcat_id' => $lowcategory_data['id'], 't1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id), 'all', $lowcategory_data['subcat_id'], array(), array('t1.id'), '', array());
    //echo PRE; print_r($allcategory_productlist);die;
    // $productlist = array();
    // if (!empty($allcategory_productlist)) {
    //   foreach ($allcategory_productlist as $product) {
    //     if ((!empty($product['lowcat_id'])) && ($product['lowcat_id'] != 'null')) {
    //       $json_array_subcat = json_decode($product['lowcat_id'], true);
    //       if (in_array($lowcategory_data['id'], $json_array_subcat)) {
    //         $productlist[] = $product;
    //       }
    //     }
    //   }
    // }
    //echo PRE;print_r($productlist);die;
    //$productdata_sort = $this->product_filter(true);
    $data['title'] = "$lowcategory_data[name] - $lowcategory_data[subcatname] - $lowcategory_data[catname]";
    $data['lowcategory'] = $lowcategory_data;
    // $data['productlist'] = $productdata_sort['productlist'];
    $data['productlist'] = $allcategory_productlist;
    // echo PRE;print_r($data['productlist']);die;

    //$data['variantlist'] = $productdata_sort['variantlist'];
    $data['breadcrumb'] = array('/' => 'Home', "cat/$lowcategory_data[catslug]" => "$lowcategory_data[catname]", "lowcategory/$lowcategory_data[subcat_id]/$lowcategory_data[subcatslug]" => "$lowcategory_data[subcatname]", '0' => "$lowcategory_data[name]");
    // $quantitylist = $this->Master_model->getall_quantity(array('t1.cat_id' => $lowcategory_data['cat_id'], 't1.status' => '1'), 'all');
    // $data['quantitylist'] = $quantitylist;
    $data['subcat_id'] = $lowcategory_data['subcat_id'];
    $this->load->view('website/lowcategory_product');
  }

}

?>