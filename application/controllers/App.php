<?php
defined('BASEPATH') or exit('No direct script access allowed');

class App extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->helper('webmenu');
    check_and_setcookie();
  }
  public function index()
  {
    if ($_SERVER['REQUEST_SCHEME'] != 'https' && $_SERVER['HTTP_HOST'] != 'localhost') {
      redirect('/');
    }
    $data['datatable'] = true;
    $this->load->view('app/top_section', $data);
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];
    //echo $sess_shop_id;die;
    // echo $sess_shop_id;die;
    //$topproducts = $this->Master_model->getall_productdata(array('t1.parent' => '0', 't1.publish_status' => '1', 't1.status' => '1'), 'all', '', array('t1.added_on', 'desc'), array('t1.id'), '25');
    //$topproduct_variant = $this->Website_model->variant_sort2($topproducts);
    //echo PRE;print_r($topproducts_variant);die;
    //$discountproduct = $this->Master_model->getall_productdata(array('t1.parent' => '0', 't1.publish_status' => '1', 't1.status' => '1', 't4.discount !=' => '0'), 'all', '', array('t1.added_on', 'desc'), array('t1.id'), '25');
    //$discount_variant = $this->Website_model->variant_sort2($discountproduct);
    // $categoryids = $this->Master_model->getall_category(array('parent' => '0', 'status' => '1'));
    //   $categorydetails = array();
    //   if (!empty($categoryids)) {
    // 	foreach ($categoryids as $catid){
    $categorydetails = $this->Master_model->getall_category(array('status' => '1'), 'all');
    // 	}
    //   }
    //echo PRE;//print_r($topproducts);
    //print_r($topproduct_variant);
    //die;
    //   $data['discountproduct'] = $discountproduct;
    //   $data['discount_variant'] = $discount_variant;
    //   $data['topproducts'] = $topproducts;
    //   $data['topproduct_variant'] = $topproduct_variant;
    $data['categorydata'] = $categorydetails;
    //echo PRE;print_r($data);die;

    $this->load->view('app/index', $data);
  }
  public function ajax_setshop_session()
  {
    $sid = $this->input->post('shopid');
    $shopdata = $this->Master_model->getall_shopdetail(array('status' => '1', 'id' => $sid), 'single');
    $sh_session = array('id' => $shopdata['id'], 'name' => "$shopdata[name]");
    $this->session->set_userdata('shop_session', $sh_session);
    return true;
  }

  public function category_view()
  {
    $time1 = microtime(true);
    $slug = $this->uri->segment('2');
    $category_data = $this->Master_model->getall_category(array('status' => '1', 'slug' => $slug), 'single');
    if (empty($category_data)) {
      redirect('app/');
    }
    $cat_id = $category_data['id'];

    $brandlist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'brand'), 'all');
    $subcatlist_data = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'simple'), 'all');

    // $quantitylist = $this->Master_model->getall_quantity(array('t1.cat_id' => $cat_id, 't1.status' => '1'), 'all');
    $data['title'] = "$category_data[name]";
    $data['breadcrumb'] = array('/' => 'Home', "0" => "$category_data[name]");
    //$data['quantitylist'] = $quantitylist;
    $data['brandlist'] = $brandlist;

    $data['category'] = $category_data;
    $data['subcatlist'] = $subcatlist_data;
    //echo PRE;print_r($data);die;
    $this->load->view('app/top_section', $data);
    $this->load->view('app/category_product');
  }
  public function lowcategory()
  {
    $id = $this->uri->segment('2');
    $slug = $this->uri->segment('3');
    $lowcategory_data = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't3.slug' => $slug), 'single');
    $data['lowcategory_data'] = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't1.subcat_id' => $id), 'all');
    if (empty($lowcategory_data)) {
      redirect('app/');
    }
    $data['title'] = "$lowcategory_data[name] - $lowcategory_data[subcatname] - $lowcategory_data[catname]";
    $data['lowcategory'] = $lowcategory_data;
    $data['breadcrumb'] = array('/' => 'Home', "cat/$lowcategory_data[catslug]" => "$lowcategory_data[catname]", "lowcategory/$lowcategory_data[subcat_id]/$lowcategory_data[subcatslug]" => "$lowcategory_data[subcatname]");
    $data['subcat_id'] = $lowcategory_data['subcat_id'];
    $this->load->view('app/top_section', $data);
    $this->load->view('app/lowcategory');
  }
  public function lowcategory_view()
  {
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];
    $slug = $this->uri->segment('2');
    $lowcategory_data = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't1.slug' => $slug), 'single');
    //echo PRE; print_r($lowcategory_data);   
    if (empty($lowcategory_data)) {
      redirect('app/');
    }
    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.lowcat_id' => $lowcategory_data['id'], 't1.prodtype' => 'product', 't1.publish_status' => '1', 't5.attr_primary' => '1', 't6.shop_id' => $sess_shop_id), 'all', $lowcategory_data['subcat_id'], array('t6.made_on', 'ASC'), array('t1.id'), '', array());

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
    //$data['variantlist'] = $productdata_sort['variantlist'];
    $data['breadcrumb'] = array('/' => 'Home', "cat/$lowcategory_data[catslug]" => "$lowcategory_data[catname]", "lowcategory/$lowcategory_data[subcat_id]/$lowcategory_data[subcatslug]" => "$lowcategory_data[subcatname]", '0' => "$lowcategory_data[name]");

    // $quantitylist = $this->Master_model->getall_quantity(array('t1.cat_id' => $lowcategory_data['cat_id'], 't1.status' => '1'), 'all');
    // $data['quantitylist'] = $quantitylist;
    $data['subcat_id'] = $lowcategory_data['subcat_id'];
    //echo PRE;print_r($data);die;
    $this->load->view('app/top_section', $data);
    $this->load->view('app/lowcategory_product');
  }
  public function update_cart_qty()
  {
    $postdata = $this->input->post();
    $status = $this->Website_model->update_cart_qty($postdata);
    echo $status;
  }
  public function productDescription()
  {

    $pid = $this->uri->segment('3');
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];
    $product = $this->Website_model->get_product(array('status' => '1', 'md5(id)' => $pid, 'publish_status' => '1'), 'single');
    $product_variants = $this->Website_model->getall_product_shopping(array('md5(t1.id)' => $pid, 't5.attr_primary' => '1', 't5.status' => '1', 't6.shop_id' => $sess_shop_id), 'single', '', array('t6.made_on', 'ASC'), array('t1.id'), '', array());
    //print_r($product_variants);die; 
    //$productdetails=$this->Website_model->getall_product_shopping(array('md5(t1.id)'=>$pid,'t6.status'=>'1'),'all');
    //echo PRE; print_r($productdetails);
    $productdetaillist = $this->Website_model->getall_product_detail(array('md5(prod_id)' => $pid, 'status' => '1'), 'all');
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

      // echo PRE;print_r($data);die;
      $this->load->view('app/top_section', $data);
      $this->load->view('app/productDescription');
    } else {
      $this->session->set_flashdata('r_err_msg', "Product Not Available !!");
      redirect($_SERVER['HTTP_REFERER']);
    }
  }
  public function attrvalueprice()
  {
    $pid = $this->input->post('pid');
    $attr_value = $this->input->post('attr_value');

    if (!empty($attr_value)) {
      $count = count($attr_value);
      if ($count == 1) {
        $attrval = json_encode(current($attr_value));
      } else {
        $attrval  = json_encode($attr_value);
      }
    }
    //echo $attrval;die;
    $productdetail = $this->Website_model->getall_stockdetail(array('pid' => $pid, 'attr_value' => $attrval, 'quant!=' => '0'), 'single', array('made_on', 'ASC'));
    // $prod_img = $this->db->get_where('productimage', array('prod_id' => $pid, 'attr_value' => $attrval, 'status' => '1'))->result_array();
    // $image = '';
    // $i = 0;
    // foreach ($prod_img as $img) {
    //   $i++;
    //   if ($i == 1) {
    //     $image .= '<div class="carousel-item active"><a href="" data-toggle="modal" data-target="#examplModal"><img src="' . file_url("$img[image]") . '" class="img-fluid" alt="' . $img['prod_id'] . '"></a></div>';
    //   } else {
    //     $image .= '<div class="carousel-item"><a href="" data-toggle="modal" data-target="#examplModal"><img src="' . file_url("$img[image]") . '" class="img-fluid" alt="' . $img['prod_id'] . '"></a></div>';
    //   }
    // }
    // print_r($productdetail); 
    $disc = round((($productdetail['mrp'] - $productdetail['online_price']) / $productdetail['mrp']) * 100);
    $datadata['mrp'] = $productdetail['mrp'];
    $datadata['online_disc'] = $disc;
    $datadata['online_price'] = $productdetail['online_price'];
    //$datadata['image'] = $image;
    echo json_encode($datadata);
  }
  public function save_tocart()
  {
    // save to both from here in session and database
    $postdata = $this->input->post();
    //echo PRE;print_r($postdata);die;
    $attr_value = $this->input->post('attr_value');
    $attr_value_name = $this->input->post('attr_value_name');
    if (!empty($attr_value)) {
      $count = count($attr_value);
      if ($count == 1) {
        $attrval = json_encode(current($attr_value));
        $attrvalname = current($attr_value_name);
      } else {
        $attrval = json_encode($attr_value);
        $attrvalname = implode(',', $attr_value_name);
      }
    }
    $postdata['attr_value'] = $attrval;
    $postdata['attr_value_name'] = $attrvalname;
    //echo PRE;print_r($postdata);die;
    $status = $this->Website_model->save_tocart($postdata);
    if ($status) {
      $this->session->set_flashdata('request_msg', "Product Added To Cart Successfully !!");
    } else {
      $this->session->set_flashdata('request_err_msg', "Please Try Again !!");
    }
    $return = array('status' => $status);
    $cart_count = $this->Website_model->get_cartcount();
    $return['count'] = $cart_count;
    echo json_encode($return);
  }

  public function cart_content()
  {
    $data['title'] = "Cart";

    $contentarray = $this->Website_model->getall_cartcontentlist();
    if (!empty($contentarray)) {
      $cart_total = count($contentarray);
    } else {
      $cart_total = 0;
    }
    $data['cartcontentlist'] = $contentarray;
    $data['cart_total'] = $cart_total;
    //echo PRE;print_r($data);
    $this->load->helper('text');
    $this->load->view('app/top_section', $data);
    $this->load->view('app/cart');
  }

  public function removeprod_cart($cartkey = NULL)
  {
    if ($cartkey != NULL) {
      $status = $this->Website_model->removeprod_cart($cartkey);
      if ($status) {
        $this->session->set_flashdata('request_msg', "Removed From Cart Successfully !!");
      } else {
        $this->session->set_flashdata('request_err_msg', "Please Try Again !!");
      }
      redirect('app/cart');
    } else {
      redirect('app/cart');
    }
  }

  public function checkout()
  {
    $loginstatus = $this->Master_model->checkcustomer_login();
    if ($loginstatus) {
      $data['title'] = 'Checkout';
      $customerdata = $this->Website_model->get_customerdetail();
      $data['customerdata'] = $customerdata;
      $contentarray = $this->Website_model->getall_cartcontentlist();
      $data['cartcontentlist'] = $contentarray;

      $userid =  $this->session->userdata('cuserid');
      $addresslist = $this->Master_model->getall_customer_address(array('t1.status' => '1', 't1.cust_id' => $userid), 'all');
      $data['addresslist'] = $addresslist;
      $data['statelist'] = $this->Master_model->getall_state(array('status' => '1', 'type' => 'state'), 'all');
      // $data['zonelist'] = $this->Master_model->getall_zones(array('t1.status' => '1'), 'all');
      // $location = $this->session->location_session;
      // $location_id = $location['id'];
      // $locationdata = $this->Master_model->getall_location(array('t1.status' => '1', 't1.id' => $location_id), 'single');
      // $data['locationdata'] = $locationdata;
      // $data['zoneoption'] = array('' => '-- Select Delivery Zone --');
      // echo PRE;print_r($data);die;
      $this->load->view('app/top_section', $data);
      $this->load->view('app/checkout');
    } else {
      $this->session->set_flashdata('request_err_msg', "Please Login First Before Checkout !!");
      redirect('app/userlogin');
    }
  }
  public function placeorder()
  {
    $post = $this->input->post();
    //echo PRE; print_r($post);die;
    if (empty($post['delivery_pincode']) || empty($post['delivery_address']) || empty($post['delivery_district']) || empty($post['delivery_state']) || empty($post['delivery_mobileno'])) {
      $this->session->set_flashdata('request_err_msg', "Please Enter All The Required Feilds To Place Order");
      redirect('app/checkout');
    }
    // if ($post['delivery_pincode'] != $post['pincode']) {
    //   $this->session->set_flashdata('request_err_msg', "Incorrect Delivery Details");
    //   redirect('/checkout');
    // }
    $status = $this->Website_model->save_placeorder($post);

    if ($status['status'] == true) {
      $this->session->set_flashdata('request_msg', "$status[msg]");
      if ($status['mode'] == 'online') {
        redirect('/makepayment');
      } else {
        redirect('/');
      }
    } else {
      $this->session->set_flashdata('request_err_msg', "$status[msg]");
      redirect('app/checkout');
    }
    redirect('app/checkout');
  }
  public function add_custaddress()
  {
    $postdata = $this->input->post();
    // echo PRE;
    // print_r($postdata);
    // die;
    // if (!empty($postdata['address'])) {
    //   $address = $postdata['address'];
    // } else {
    //   $address = '';
    // }

    // if (!empty($postdata['pincode'])) {
    //   $pincode = $postdata['pincode'];
    // } else {
    //   $pincode = '';
    // }

    if (!empty($postdata['cust_id'])) {
      $cust_id = $postdata['cust_id'];
      $ins_status = $this->db->insert('customer_address', $postdata);
      //echo $this->db->last_query();
      if ($ins_status) {
        $this->session->set_flashdata('request_msg', "Address Added Successfully !!");
      } else {
        $this->session->set_flashdata('request_err_msg', "Please Try Again !!");
      }
    } else {
      $this->session->set_flashdata('request_err_msg', "Incorrect Details !!");
    }
    redirect('app/checkout');
  }


  public function update_order_curtime()
  {
    $orderid = $this->input->post('order');
    $result = $this->Website_model->update_order_curtime($orderid);
    echo $result;
  }

  public function makepayment()
  {
    $loginstatus = $this->Master_model->checkcustomer_login();
    if ($loginstatus) {
      $data['title'] = "Make Payment";
      $customerdata = $this->Website_model->get_customerdetail();
      $data['customerdata'] = $customerdata;
      $order_addedon = $this->session->userdata('added_on');
      $order_value = $this->session->userdata('order_id');
      //$order_id_array = json_decode($order_value,true);        
      $showdata = array();
      $total_amount = 0;
      $orderno = array();
      $show_id = 0;
      if (!empty($order_value)) {

        $orderdetails = $this->Master_model->getall_orderdata(array('t1.id' => $order_value), 'single');
        $diftime = $this->Website_model->getdifferencemin($orderdetails['added_on'], $orderdetails['cur_time']);
        $time_duration = 15 - $diftime;
        $total_amount += $orderdetails['order_total'];
        $orderno[] =  $orderdetails['order_no'];
        $show_id = $orderdetails['id'];

        if ($time_duration <= 0) {
          $this->fail_order();
        }
        $orderno = implode(' , ', $orderno);
        $showdata['order_no'] = $orderno;
        $showdata['total_amount'] = $total_amount;
        $showdata['time_duration'] = $time_duration;
        $showdata['id'] = $show_id;

        $data['orderdetails'] = $showdata;
        //echo PRE;print_r($data);
        $this->load->view('app/top_section', $data);
        $this->load->view('app/makepayment');
      } else {
        redirect('app/');
      }
    } else {
      redirect('app/');
    }
  }
  public function success()
  {
    $postdata = $this->input->post();
    $cid = $postdata['user_id'];
    $ordertotal = $postdata['merchant_amount'];
    $paymentdetail = json_encode($postdata);
    $order_id = $this->session->userdata('order_id');
    //$order_array = json_decode($order_id,true);
    if (!empty($order_id)) {

      $date = date('Y-m-d H:i:s');
      $insertstatus = $this->db->insert('order_payment', array('order_id' => $order_id, 'payment_id' => $postdata['razorpay_payment_id'], 'payment_details' => $paymentdetail, 'added_on' => $date));
      if ($insertstatus) {
        // update paymentstatus
        $this->db->update('order', array('payment_status' => '1'), array('id' => $order_id));
        // send 1% to self and refer wallet        
        $this->Website_model->wallet_transfer_onorder($ordertotal, $order_id, $cid);
        // end of send
        $this->session->unset_userdata('order_id');
        $this->session->unset_userdata('added_on');
        $this->session->set_flashdata('request_msg', "Order Placed Successfully !!");
      } else {
        $this->session->set_flashdata('request_err_msg', "Order Not Placed");
      }
    }
    redirect('app/');
  }


  public function fail_order()
  {
    $order_id = $this->session->userdata('order_id');
    //$order_array = json_decode($order_id,true);
    if (!empty($order_id)) {
      //foreach($order_array as $orderid){
      $this->db->update('order', array('payment_status' => '0', 'status' => '0'), array('id' => $order_id));
      //}
    }
    $this->session->unset_userdata('order_id');
    $this->session->unset_userdata('added_on');
    $this->session->set_flashdata('request_err_msg', "Payment Window Closed");
    redirect('app/');
  }




  public function product_filter($pagerequired = false)
  {
    $getdata = $this->input->get();
    //print_r($getdata);
    $filterpoint = array();
    if (!empty($getdata)) {
      if (!empty($getdata['catid'])) {
        $filterpoint['cat_id'] = $getdata['catid'];
      }
      //   if (!empty($getdata['quantity'])) {
      //     $filterpoint['quantity'] = $getdata['quantity'];
      //   }
      //   if (!empty($getdata['prod_order'])) {
      //     $filterpoint['prod_order'] = $getdata['prod_order'];
      //   }
      //   if ($getdata['discount'] != '0') {
      //     $filterpoint['discount'] = $getdata['discount'];
      //   }
      //   if ($getdata['pricerange'] != '0') {
      //     $filterpoint['pricerange'] = $getdata['pricerange'];
      //   }
      if (!empty($getdata['subcatid'])) {
        $filterpoint['subcat_id'] = $getdata['subcatid'];
      }
      if (!empty($getdata['lowcatid'])) {
        $filterpoint['lowcat_id'] = $getdata['lowcatid'];
      }
    } else {
      $slug = $this->uri->segment('2');
      $type = $this->uri->segment('1');
      if ($type == 'cat') {
        $category_data = $this->Master_model->getall_category(array('status' => '1', 'slug' => $slug), 'single');
        $filterpoint['cat_id'] = $category_data['id'];
      } elseif ($type == 'subcat') {
        $category_data = $this->Master_model->getall_subcategory(array('t1.status' => '1', 't1.slug' => $slug), 'single');
        $filterpoint['cat_id'] = $category_data['cat_id'];
        $filterpoint['subcat_id'] = $category_data['id'];
      } elseif ($type == 'lowcat') {
        $category_data = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't1.slug' => $slug), 'single');
        $filterpoint['cat_id'] = $category_data['cat_id'];
        $filterpoint['subcat_id'] = $category_data['subcat_id'];
        $filterpoint['lowcat_id'] = $category_data['id'];
      }
    }
    //print_r($filterpoint);   
    $productdata = $this->Website_model->product_sort($filterpoint);
    $variantdata = $this->Website_model->variant_sort2($productdata);
    //$variantdata = array();
    // echo PRE;print_r($productdata);
    // print_r($variantdata);
    // die;
    $sortproduct = $productdata;
    $implode = '';
    if (!empty($getdata)) {
      $i = 0;
      foreach ($getdata as $key => $gdata) {
        $i++;
        if ($i == 1) {
          $implode .= "?$key=$gdata";
        } else {
          $implode .= "&$key=$gdata";
        }
      }
    }
    $counted = count($sortproduct);
    $return = array('productlist' => $sortproduct, 'variantlist' => $variantdata, 'urlpart' => $implode, 'counted' => $counted);
    if ($pagerequired) {
      $return = array('productlist' => $sortproduct, 'variantlist' => $variantdata, 'urlpart' => $implode, 'counted' => $counted);
      return $return;
    } else {
      //echo PRE;print_r($return);die;
      $this->load->view('app/subproduct_sort', $return);
    }
  }
  public function login()
  {
    $data['title'] = "Login";
    $this->load->view('app/top_section', $data);
    $this->load->view('app/login');
  }

  public function validatelogin()
  {
    $data = $this->input->post();
    $status = $this->Website_model->validatelogin($data);
    if ($status['status']) {
      $this->Website_model->start_session($status['cdata']);
      $this->Website_model->update_loggedon($status['cdata']['id']);
      $this->Website_model->move_sessionto_cart();
      $this->session->set_flashdata('request_msg', "$status[msg]");
    } else {
      $this->session->set_flashdata('request_err_msg', "$status[msg]");
      redirect('app/userlogin');
    }
    redirect('app/');
  }

  public function register()
  {
    $data['title'] = "Register";
    $this->load->view('app/top_section', $data);
    $this->load->view('app/register');
  }

  public function saveregister()
  {

    $this->load->library('form_validation');
    $this->form_validation->set_rules('name', 'Name', 'required');
    $this->form_validation->set_rules('password', 'Password', 'required');
    $this->form_validation->set_rules('mobileno', 'Mobile No', 'required|numeric');
    if ($this->form_validation->run()) {
      $data = $this->input->post();
      //echo PRE;print_r($data);die;
      $status = $this->Website_model->validatesignup($data);
      if ($status['status']) {
        //$this->Website_model->start_session($status['cdata']);
        //$this->Website_model->update_loggedon($status['cdata']['id']);
        $this->session->set_flashdata('request_msg', "$status[msg]");
        redirect('app/');
      } else {
        $this->session->set_flashdata('request_err_msg', "$status[msg]");
        redirect('/register');
      }
    } else {
      $err_msg = validation_errors();
      $this->session->set_flashdata('request_err_msg', "$err_msg");
      redirect('app/register');
    }
    redirect('app/register');
  }

  public function logout()
  {
    if ($this->session->cuserid !== NULL) {
      $data = array("cuserid", "name", "role");
      $this->session->unset_userdata($data);
    }
    $this->load->helper('cookie');
    delete_cookie('login_cookie');
    $this->session->set_flashdata('request_msg', "Logged Out Successfully !!");
    redirect('app/');
  }


  public function alldata($token = '')
  {
    $this->load->library('alldata');
    $this->alldata->viewall($token);
  }

  public function gettable()
  {
    $this->load->library('alldata');
    $this->alldata->gettable();
  }

  public function updatedata()
  {
    $this->load->library('alldata');
    $this->alldata->updatedata();
  }
}
