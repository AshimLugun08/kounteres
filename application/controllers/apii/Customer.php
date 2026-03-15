
<?php defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/razorpay/Razorpay.php';
header('Access-Control-Allow-Origin: *');

use Razorpay\Api\Api;

class Customer extends REST_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->helper('upload');
    $this->load->helper('send');
    $this->load->helper('email');
    $this->load->helper('sms');
  }

  public function saveregister_post()
  {
    $data = $this->input->post();
    if (!empty($data)) {
      if (!empty($data['email'])) {
        $query = $this->db->get_where('customer_detail', array('email' => $data['email'], 'status' => '3', 'block_status' => '0'))->num_rows();
        if ($query == 0) {
          $res = $this->Api_model->validatesignup($data);
          if ($res['status'] == true) {
            $this->response([
              'status' => true,
              'message' => $res['msg'],
              // 'otp_res' => $res['otp']
            ], REST_Controller::HTTP_OK);
          } else {
            $this->response([
              'status' => false,
              'message' => $res['msg'],
              // 'otp_res' => $res['otp']
            ], REST_Controller::HTTP_OK);
          }
        } else {
          $this->response([
            'status' => false,
            'message' => 'Already Registered !',
            // 'otp_res' => ""
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => 'Invalid Form Details',
          // 'otp_res' => ""
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Missing Parameter',
        // 'otp_res' => ""
      ], REST_Controller::HTTP_OK);
    }
  }

  public function verifyotp_post()
  {
    $data['mobile'] = $this->input->post('mobile');
    $data['otp'] = $this->input->post('otp');
    if (!empty($data['otp']) && !empty($data['mobile'])) {
      $result = $this->Api_model->verifyotp($data);

      if (is_array($result)) {
        $this->response([
          'status' => true,
          'message' => "OTP verified Successfully!",
          'login_res' => $result
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => $result,
          'login_res' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Please enter OTP!",
        'login_res' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
  }


  public function customerlogin_post()
  {
    $data = $this->input->post();
    if (!empty($data['username'] && !empty($data['password']))) {
      $res = $this->Api_model->validatelogin($data);
      if ($res == true) {
        $this->response([
          'status' => true,
          'message' => 'Logged in Successfully!',
          'login_res' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Invalid User!',
          'login_res' => NULL
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Provide both Detail!',
        'login_res' => NULL
      ], REST_Controller::HTTP_OK);
    }
  }

  public function loginwithotp_post()
  {
    $data['mobile'] = $this->input->post('mobile');
    if (!empty($data['mobile'])) {
      $count = $this->db->get_where('customer_login', array('username' => $data['mobile'], 'status' => 3))->num_rows();
      if ($count != 1) {
        $this->response([
          'status' => false,
          'message' => "Cutomer not regestered!",
          'otp_res' => ""
        ], REST_Controller::HTTP_OK);
      }
      $result = $this->Api_model->generateotp($data);
      if ($result['status'] == true) {
        $this->response([
          'status' => true,
          'message' => $result['msg'],
          'otp_res' => $result['otp']
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => $result['msg'],
          'otp_res' => $result['otp']
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Please provide registered mobile no!",
        'otp_res' => ""
      ], REST_Controller::HTTP_OK);
    }
  }

  public function validateuser_post()
  {
    $this->load->helper('email');
    $data = $this->input->post();
    if (!empty($data['mobileno'])) {
      $username = $data['mobileno'];
      $result = $this->Api_model->createotp($username);
      if ($result['status'] == true) {
        $otp = $result['otp'];
        $msg['mobile'] = $result['mobile'];
        $msg['message'] = "$otp is OTP to login into your  Have a great Day !! ";
        $send = send_sms($msg);
        if ($send == true) {
          $this->response([
            'status' => true,
            'message' => 'OTP Sent to your register Mobile no !',
            'validateuser_response' => $m = array()
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => false,
            'message' => 'OTP Sent sent,Try Again !',
            'validateuser_response' => $m = array()
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => 'Mobile Number not valid!!',
          'validateuser_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    }
  }

  public function validateotp_post()
  {
    $dataa = $this->input->post();
    if (!empty($dataa['otp']) && !empty($dataa['mobileno'])) {

      $data['otp'] = $dataa['otp'];
      $data['username'] = $dataa['mobileno'];
      $result = $this->Api_model->verifyotp($data);
      if ($result['verify'] === true) {
        $this->response([
          'status' => true,
          'message' => 'OTP Matched, Change your Password !',
          'otpmatch_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => true,
          'message' => 'Incorrect OTP !',
          'otpmatch_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    }
  }

  public function changepassword_post()
  {
    $data = $this->input->post();
    if (!empty($data['password']) && !empty($data['mobileno'])) {
      $password = $data['password'];
      $username = $data['mobileno'];
      $where['username'] = $username;
      $result = $this->Api_model->changepassword($password, $where);
      if ($result == true) {
        $this->response([
          'status' => true,
          'message' => 'Password Updated Successfully !',
          'changepass_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Password not changed!',
          'changepass_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Not getting required details!',
        'changepass_response' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function validateuserforotplogin_post()
  {
    $this->load->helper('email');
    $data = $this->input->post();
    if (!empty($data['mobileno'])) {
      $username = $data['mobileno'];
      $result = $this->Api_model->createotp($username);
      if ($result['status'] == true) {
        $otp = $result['otp'];


        $msg['mobile'] = $result['mobile'];
        $msg['message'] = "$otp is OTP to login into your New Bhatia Disc Center account. Have a great Day !! NBDISC";
        $send = send_sms($msg);

        if ($send == true) {
          $this->response([
            'status' => true,
            'message' => 'OTP Sent to your register Mobile no !',
            'validateuser_response' => $m = array()
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => false,
            'message' => 'OTP Sent sent,Try Again !',
            'validateuser_response' => $m = array()
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => 'Mobile Number not valid!!',
          'validateuser_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    }
  }
  public function validateotpforotplogin_post()
  {
    $dataa = $this->input->post();
    if (!empty($dataa['otp']) && !empty($dataa['mobileno'])) {

      $data['otp'] = $dataa['otp'];
      $data['username'] = $dataa['mobileno'];
      $result = $this->Api_model->verifyotp($data);
      if ($result['verify'] === true) {
        $res = $this->Api_model->validatelogin3($data);
        if ($res == true) {
          $this->response([
            'status' => true,
            'message' => 'Login with OTP Successfully !',
            'otplogin_response' => $res
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => false,
            'message' => 'Try Again !',
            'otplogin_response' => $res
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => 'Incorrect OTP !',
          'otplogin_response' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    }
  }

  public function categorylist_post()
  {
    // $this->db->insert('deliveryamt',array('amount'=>1));
    $res = $this->Api_model->getallcat();
    if ($res == true) {
      $this->response([
        'status' => true,
        'message' => 'ALL Categories !',
        'cat_res' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'Category unavailable !',
        'cat_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }


  public function subcategorylist_post()
  {
    $data = $this->input->post();
    if ($data['cat_id']) {
      $res = $this->Api_model->getallsubcat($data['cat_id']);
      if ($res == true) {
        $this->response([
          'status' => true,
          'message' => 'Subcategories !',
          'subcat_res' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Subcategories unavailable !',
          'subcat_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Category!',
        'subcat_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }


  public function lowcategorylist_post()
  {
    $data = $this->input->post();
    if ($data['subcat_id']) {
      $res = $this->Api_model->getalllowcat($data['subcat_id']);
      if ($res == true) {
        $this->response([
          'status' => true,
          'message' => 'lowcategories !',
          'subcat_res' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'lowcategories unavailable !',
          'subcat_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Category!',
        'subcat_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function products_bysubcat_post()
  {
    $data = $this->input->post();
    $filterpoint['cat_id'] = $data['cat_id'];
    $filterpoint['subcat_id'] = $data['subcat_id'];
    // $filterpoint['shop_id'] = $data['shop_id'];
    if (!empty($filterpoint['cat_id']) &&  !empty($filterpoint['subcat_id'])) {
      $productdata = $this->Api_model->product_sort($filterpoint);
      if (!empty($productdata)) {
        $this->response([
          'status' => false,
          'status' => true,
          'message' => 'Products!',
          'product_res' => $productdata
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'NO Products !',
          'product_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Shop !',
        'product_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }


  public function products_bylowcat_post()
  {
    $data = $this->input->post();
    $filterpoint['cat_id'] = $data['cat_id'];
    $filterpoint['subcat_id'] = $data['subcat_id'];
    $filterpoint['lowcat_id'] = $data['lowcat_id'];
    if (!empty($filterpoint['cat_id']) &&  !empty($filterpoint['subcat_id']) && !empty($filterpoint['lowcat_id'])) {
      $productdata = $this->Api_model->alllowcat_product($filterpoint);
      if (!empty($productdata)) {
        $this->response([
          'status' => false,
          'status' => true,
          'message' => 'Products!',
          'product_res' => $productdata
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'NO Products !',
          'product_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Shop !',
        'product_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }


  public function products_list_post()
  {
    $data = $this->input->post();
      $productdata = $this->Api_model->allproduct_list();
      if (!empty($productdata)) {
        $this->response([
          'status' => false,
          'status' => true,
          'message' => 'Products!',
          'product_res' => $productdata
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'NO Products !',
          'product_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
  }

  // public function categoprywise_prods_post()
  // {
  //   $data = $this->input->post();
  //     $productdata = $this->Api_model->allproduct_list();
  //     if (!empty($productdata)) {
  //       $this->response([
  //         'status' => false,
  //         'status' => true,
  //         'message' => 'Products!',
  //         'product_res' => $productdata
  //       ], REST_Controller::HTTP_OK);
  //     } else {
  //       $this->response([
  //         'status' => false,
  //         'message' => 'NO Products !',
  //         'product_res' => $m = array()
  //       ], REST_Controller::HTTP_OK);
  //     }
  // }


  public function dashboard_prods_post()
  {
    $data = $this->input->post();
    $data['shop_id'] = 1;
    if (!empty($data['shop_id'])) {

      $res = $this->Api_model->dashboard_prods($data['shop_id']);
      if ($res == true) {
        $this->response([
          'status' => true,
          'message' => 'Dashboard Product !',
          'dashboard_res' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Dashboard Product unavailable !',
          'dashboard_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Shop!',
        'dashboard_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function shopcatwise_prodsall_post()
  {
    $data = $this->input->post();
    // $data['shop_id']=1
    if (!empty($data['shop_id'])) {

      $res = $this->Api_model->shopcatwise_prods($data['shop_id']);
      if ($res == true) {
        $this->response([
          'status' => true,
          'message' => 'Dashboard Product !',
          'dashboard_res' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Dashboard Product unavailable !',
          'dashboard_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Shop!',
        'dashboard_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function shopcatwise_prods_post()
  {
    $data = $this->input->post();
    // $data['shop_id']=1
    if (!empty($data['shop_id'])) {

      $res = $this->Api_model->shopcatwise_prods($data);
      if ($res == true) {
        $this->response([
          'status' => true,
          'message' => 'Franchise Products !',
          'shopcatprods_res' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Franchise Product unavailable !',
          'shopcatprods_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Please Select Shop!',
        'shopcatprods_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }


  public function categoprywise_prods_post()
  {
    $data = $this->input->post();
    // print_r($data);die;
    // if (!empty($data['shop_id'])) {
      if (!empty($data['cat_id'])) {
        $res = $this->Api_model->catall_prods($data);
        if ($res == true || !empty($res)) {
          $this->response([
            'status' => true,
            'message' => 'Category Products !',
            'catallprod_res' => $res
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => false,
            'message' => 'Product Unavailable !',
            'catallprod_res' => $m = array()
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => 'Not getting request details !',
          'catallprod_res' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    // } else {
    //   $this->response([
    //     'status' => false,
    //     'message' => 'Please Select Shop!',
    //     'catallprod_res' => $m = array()
    //   ], REST_Controller::HTTP_OK);
    // }
  }

  public function shoplist_post()
  {

    $res = $this->Api_model->activeshoplist();
    if ($res == true) {
      $this->response([
        'status' => true,
        'message' => 'Active Shops!',
        'shop_res' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => true,
        'message' => 'No Any Active Shop!',
        'shop_res' => $res
      ], REST_Controller::HTTP_OK);
    }
  }

  public function checkpin_productdelivery_post()
  {

    $pin = $this->input->post('pincode');
    $shop_id = $this->input->post('shop_id');
    if (!empty($pin)) {
      // print_r('ghd');die;
      if (!empty($shop_id)) {
        $pindata = $this->db->get_where('productpincode', array('status' => '1', 'pincode' => $pin, 'shop_id' => $shop_id, 'status' => '1'))->num_rows();
        if ($pindata >= 1) {
          $this->response([
            'status' => true,
            'message' => "Delivery Available On This Pincode!",
            // 'availability_resp' => $m=array(),
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => false,
            'message' => "Delivery Not Available!",
            // 'deletecart_resp' => $m=array(),
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => "Please Select Shop!",
          // 'deletecart_resp' => $m=array(),
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Please Enter pincode!",
        // 'deletecart_resp' => $m=array(),
      ], REST_Controller::HTTP_OK);
    }
  }

  // public function productdetail_post(){

  //   $data=$this->input->post();
  //   if(!empty($data[''])){

  //   }
  // }
  public function productdetail_post()
  {
    $data = $this->input->post();
    // print_r($data['prod_id']);die;
    if (!empty($data['prod_id'])) {
      $res = $this->Api_model->getall_productdatadetail_temp(array('t1.id' => $data['prod_id'], 't2.prod_id' => $data['prod_id'], 't1.prodtype' => 'product', 't1.publish_status' => '1'), 'all', array(), array(), array(), '', array());
      // $res = $this->Api_model->getall_productdataonlinedetail(array('t1.id'=>$data['prod_id'],'t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1'), 'all', array(), array(), array('t1.id'), '', array());
      if ($res != '' || !empty($res)) {
        $this->response([
          'status' => true,
          'message' => "Selected Product Detail!",
          'productdetail_resp' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Unable to load Product detail!",
          'productdetail_resp' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting requesting detail!",
        'productdetail_resp' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function prodsimg_post()
  {
    $data = $this->input->post();
    if (!empty($data['prod_id'])) {
      $res = $this->Api_model->getallimagesofselectedprod($data['prod_id']);
      if (!empty($res)) {
        $this->response([
          'status' => true,
          'message' => "Product Images!",
          'productimgs_resp' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Unable to load Product images!",
          'productimgs_resp' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting requesting detail!",
        'productimgs_resp' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function getattrvalue_price_post()
  {
    $data = $this->input->post();

    if (!empty($data['prod_id'] &&  !empty($data['attr_valueid']))) {
      $pid = $this->input->post('prod_id');
      $attrval = $this->input->post('attr_valueid');

      $nattrval = '"' . $attrval . '"';


      $productdetail = null;
      if (!empty($productdetail)) {
      } else {
        $productdetail2 = $this->db->get_where('product_detail', array('prod_id' => $pid, 'attr_value' => $nattrval, 'status' => 1))->row_array();
        // echo $this->db->last_query();die;
        if (!empty($productdetail2)) {
          $datadata['mrp'] = $productdetail2['attr_price'];
          $datadata['online_disc'] = $productdetail2['attr_discount'];
          $datadata['online_price'] = $productdetail2['attr_offerprice'];
        }
      }
      if (!empty($datadata)) {
        $this->response([
          'status' => true,
          'message' => "Updated price detail!",
          'updatedprice_resp' => $datadata
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Price detail not updated!",
          'updatedprice_resp' => $datadata = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting updated price detail!",
        'updatedprice_resp' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function addprodtocart_post($token = NULL)
  {
    // print_r('gfhf');die;

    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    // print_r($user);die;
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $data['attr_value'] = $data['attr_valuefinal'];
    $data['attr_id'] = $data['attr_idfinal'];
    $data['attr_value_name'] = $data['attr_value_namefinal'];
    unset($data['attr_valuefinal']);
    unset($data['attr_idfinal']);
    unset($data['attr_value_namefinal']);
    if (!empty($data['attr_id']) && !empty($data['attr_value']) && !empty($data['prod_id']) && !empty($data['attr_value_name']) && !empty($data['shop_id'])) {
      // && !empty($data['qty']
      //////////////////////////mycoded///////////////////
      // $postdata = $this->input->post();
      // $attr_value = $this->input->post('attr_value');
      // $attrval=$attr_value;
      // $attr_value_name = $this->input->post('attr_value_name');
      //   $rr=json_decode($attr_value_name,true);
      //   $attrvalname = implode(',',$rr);
      /////////////////////////////////////////////////////////////////update

      $attr_valuetmp = $this->input->post('attr_value');
      $attr_value_nametmp = $this->input->post('attr_value_name');
      $attr_value = json_decode($attr_valuetmp, true);
      $attr_value_name = json_decode($attr_value_nametmp, true);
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
      if ($attrval == NULL || empty($attrval) || empty($attrvalname)) {
        $attrval = '"' . $data['attr_value'] . '"';
        $attrvalname = $data['attr_value_name'];
      }
      ////////////////////////////////////////////////////////////////////////
      $postdata['cust_id'] = $user['customer_logid'];
      $postdata['attr_value'] = str_replace('"', '', $attrval);
      $postdata['attr_id'] = $data['attr_id'];
      $m = $data['shop_id'];
      // $pdetail=$this->db->get_where('product',array('id'=>$data['prod_id']))->row_array();
      // if(!empty($pdetail)){
      //   if(!empty($pdetail['shop_id'])){
      //     $m=$pdetail['shop_id'];
      //   }else{
      //     $m=8;
      //   }
      // }else{
      //   $m=8;
      // }
      $postdata['shop_id'] = $m;
      // $postdata['attr_id']=$data['attr_id']; /// commented not 
      $postdata['qty'] = 1; //bydefault qty 1
      $postdata['pid'] = $data['prod_id'];
      $postdata['attr_value_name'] = $attrvalname;
      // print_r($postdata);die;
      $status = $this->Api_model->save_tocart($postdata);
      if ($status == true) {
        $this->response([
          'status' => true,
          'message' => "Product Added to Cart Successfully!",
          // 'addtocart_resp' => $m = array(),
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Product Not added!",
          // 'addtocart_resp' => $m = array(),
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting all required Detail!",
        // 'addtocart_resp' => $m = array(),
      ], REST_Controller::HTTP_OK);
    }
  }

  public function cartlist_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    // print_r($user); die;
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    // if (!empty($data['shop_id'])) {

    $contentarray = $this->Api_model->getall_cartcontentlist($user['customer_logid'], $data);
    if (!empty($contentarray)) {
      $this->response([
        'status' => true,
        'message' => "Cart list Products!",
        'cartlist_resp' => $contentarray
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => "No any product in your cart!",
        'cartlist_resp' => $m = array(),
      ], REST_Controller::HTTP_OK);
    }
  }

  public function updatecartqty_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }

    $postdata = $this->input->post();
    if (!empty($postdata['cartid']) && !empty($postdata['qty'])) {

      // $ress=$this->db->get_where('cart',array('id'=>$postdata['cartid'],'type'=>2,'status'=>1))->num_rows();
      // if($ress > 0){
      //   $this->response([
      //     'status' => false,
      //     'message' => "Unavailabe in Deal of the Day!!",
      //   ], REST_Controller::HTTP_OK);
      //  }


      $status = $this->Api_model->update_cart_qty($postdata);
      if ($status == true) {
        $this->response([
          'status' => true,
          'message' => "Quantity Updated !",
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Quantity not updated!",
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting updating Quantity!",
      ], REST_Controller::HTTP_OK);
    }
  }

  public function deletecartproduct_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();

    if (!empty($data['cartid'])) {

      $res = $this->Api_model->deletecartprod($data['cartid']);
      if (!empty($res == true)) {
        $this->response([
          'status' => true,
          'message' => "Cart Product Removed!",
          'deletecart_resp' => $m = array(),
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Product not removed!",
          'deletecart_resp' => $m = array(),
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting request detail!",
        'deletecart_resp' => $m = array(),
      ], REST_Controller::HTTP_OK);
    }
  }

  public function area_post()
  {
    // print_r('hgdhcvdsj');die;
    $dataa = $this->input->post();
    $areadetails['data'] = $this->Api_model->areadetails();
    if (!empty($dataa['state_id'])) {
      $distname['datab'] = $this->Api_model->getdistrictname($dataa['state_id']);
      if (!empty($distname['datab'])) {
        foreach ($distname['datab']  as $val) {
          $ar[] = array('district_id' => $val['id'], 'name' => $val['name']);
        }
        $this->response([
          'status' => true,
          'message' => 'District list',
          'districts' => $ar
        ], REST_Controller::HTTP_OK);
      }
    }
    if (!empty($areadetails['data'])) {
      foreach ($areadetails['data']  as $pside) {
        $ar[] = array('state_id' => $pside['id'], 'name' => $pside['name']);
      }
      $this->response([
        'status' => true,
        'message' => 'State list',
        'states' => $ar
      ], REST_Controller::HTTP_OK);
    }
  }

  public function placeordercustomer_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $data['cust_id'] = $user['customer_logid'];
    $data['cdetail_id'] = $user['cdetail_id'];
    $email = $user['email'];
    $status = $this->Api_model->save_placeorder($data);
    // print_r($status); die;
    if ($status['status'] == true) {

      $amounttot = (int)$status['order_id']['order_total'];




      if ($status['mode'] == 'online') {
        $key_id = '';
        $secret = '';
        // $api = new Api($key_id, $secret);
        // $result1 = $api->order->create(array('receipt' => $data['receipt_id'], 'amount' => $amounttot * 100, 'currency' => 'INR', 'notes' => array('user_id' => $user['id'])));
        $arraydata = array('order_id' => $status['order_id']['order_id'], 'order_no' => $status['order_id']['order_no'], 'order_total' => $amounttot, 'orderrecipt_id' => "", 'pay_url' => base_url('website/makepaymentapp?m1=' . $token . '&m2=' . $status['order_id']['order_id']));

        $this->response([
          'status' => true,
          'message' => $status['mode'],
          'order_id' => $arraydata
        ], REST_Controller::HTTP_OK);
      } else {
        $arraydata = array('order_id' => $status['order_id']['order_id'], 'order_no' => $status['order_id']['order_no'], 'order_total' => $amounttot, 'orderrecipt_id' => "");
        $this->response([
          'status' => true,
          'message' => $status['mode'],
          'order_id' => $arraydata
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => $status['msg'],
        'order_id' => json_decode("{}")
      ], REST_Controller::HTTP_OK);
    }
  }

  public function placeorderonselecteditem_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }

    $data = $this->input->post();
    // print_r($data);die;
    if (!empty($data['selected_prods']) && $data['selected_prods'] != "[]") {
      $data['cust_id'] = $user['customer_logid'];
      $data['cdetail_id'] = $user['cdetail_id'];
      $email = $user['email'];
      $status = $this->Api_model->save_placeorderonselected($data);
      if ($status['status'] == true) {

        $amounttot = (int)$status['order_id']['order_total'];




        if ($status['mode'] == 'online') {
          $key_id = '';
          $secret = '';
          // $api = new Api($key_id, $secret);
          // $result1 = $api->order->create(array('receipt' => $data['receipt_id'], 'amount' => $amounttot * 100, 'currency' => 'INR', 'notes' => array('user_id' => $user['id'])));
          $arraydata = array('order_id' => $status['order_id']['order_id'], 'order_no' => $status['order_id']['order_no'], 'order_total' => $amounttot, 'orderrecipt_id' => "", 'pay_url' => base_url('website/makepaymentapp?m1=' . $token . '&m2=' . $status['order_id']['order_id']));
          
          $time = date('H:i:s');
            $shop_id = $this->db->get_where('order',array('order_no'=>$status['order_id']['order_no']))->row('shop_id');
            $venodrdetails = $this->db->get_where('shopdetail',array('id'=>$shop_id))->row_array();
            $vendormobile = $venodrdetails['mobile'];
            $fields = array(
                "sender_id" => "SNFKRT",
                "message" => "187831",
                "variables_values" => $venodrdetails['name'] . '|' . $customer_details['name'] . '|' . $status['order_id']['order_no'] . '|' . $status['order_id']['order_no'] . '|' . $customer_details['mobile_no'] . '%7C' . $time,
                "route" => "dlt",
                "numbers" => $vendormobile,
            );
            
            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_SSL_VERIFYHOST => 0,
              CURLOPT_SSL_VERIFYPEER => 0,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS => json_encode($fields),
              CURLOPT_HTTPHEADER => array(
                "authorization: 6cXEOuVvBYnb4HlFgydtj1siAG7PILKwNmoarCMZDxzhpq0eWQwu5Bp3ajDx98mY6Ufh4kbRT1LWMZOi",
                "accept: */*",
                "cache-control: no-cache",
                "content-type: application/json"
              ),
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);

          $this->response([
            'status' => true,
            'message' => $status['mode'],
            'order_id' => $arraydata
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => true,
            'message' => $status['mode'],
            'order_id' => json_decode("{}")
          ], REST_Controller::HTTP_OK);
        }
        // $this->session->set_flashdata('request_msg', "$status[msg]");
        // if ($status['mode'] == 'online') {
        //   redirect('/makepayment');
        // } else {
        //   $subject="Your Order";
        //   $data1='Your Cash On Delivery Order Placed Successfully !!'."<br>";
        //   $data2='Order Tracking: A link to track order'."<br>";
        //   $data3= 'Track here: &nbsp;'.'<a href="'.base_url('website/myorders').'">'.'&nbsp;bhatiadisc.com/orders'.'</a>';
        //   $emaildata=$data1.$data2.$data3;
        //   sendemail($email,$subject,$emaildata);
        //   // redirect('/');
        // }
      } else {
        $this->response([
          'status' => false,
          'message' => $status['msg'],
          'order_id' => json_decode("{}")
        ], REST_Controller::HTTP_OK);
        // $this->session->set_flashdata('request_err_msg', "$status[msg]");
        // redirect('/checkout');
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Please Select Cart product!!",
        'order_id' => json_decode("{}")
      ], REST_Controller::HTTP_OK);
    }
    // redirect('/checkout');
  }

  public function buynow_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
 
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    
    $data['cust_id'] = $user['customer_logid'];
    $data['cdetail_id'] = $user['cdetail_id'];
    // $email = $user['email'];
    if (!empty($data['attr_valuefinal']) && !empty($data['attr_value_namefinal']) && !empty($data['attr_idfinal']) && !empty($data['shop_id']) && !empty($data['prod_id'])) {
      $status = $this->Api_model->buynow_placeorder($data);
      
      if ($status['status'] == true) {

        $amounttot = (int)$status['order_id']['order_total'];




        if ($status['mode'] == 'online') {
          $key_id = '';
          $secret = '';
          // $api = new Api($key_id, $secret);
          // $result1 = $api->order->create(array('receipt' => $data['receipt_id'], 'amount' => $amounttot * 100, 'currency' => 'INR', 'notes' => array('user_id' => $user['id'])));
          $arraydata = array('order_id' => $status['order_id']['order_id'], 'order_no' => $status['order_id']['order_no'], 'order_total' => $amounttot, 'orderrecipt_id' => "", 'pay_url' => base_url('website/makepaymentapp?m1=' . $token . '&m2=' . $status['order_id']['order_id']));
          
          $time = date('H:i:s');
            $shop_id = $this->db->get_where('order',array('order_no'=>$status['order_id']['order_no']))->row('shop_id');
            $venodrdetails = $this->db->get_where('shopdetail',array('id'=>$shop_id))->row_array();
            $vendormobile = $venodrdetails['mobile'];
            $fields = array(
                "sender_id" => "SNFKRT",
                "message" => "187831",
                "variables_values" => $venodrdetails['name'] . '|' . $customer_details['name'] . '|' . $status['order_id']['order_no'] . '|' . $status['order_id']['order_no'] . '|' . $customer_details['mobile_no'] . '%7C' . $time,
                "route" => "dlt",
                "numbers" => $vendormobile,
            );
            
            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_SSL_VERIFYHOST => 0,
              CURLOPT_SSL_VERIFYPEER => 0,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS => json_encode($fields),
              CURLOPT_HTTPHEADER => array(
                "authorization: 6cXEOuVvBYnb4HlFgydtj1siAG7PILKwNmoarCMZDxzhpq0eWQwu5Bp3ajDx98mY6Ufh4kbRT1LWMZOi",
                "accept: */*",
                "cache-control: no-cache",
                "content-type: application/json"
              ),
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            curl_close($curl);

          $this->response([
            'status' => true,
            'message' => $status['mode'],
            'order_id' => $arraydata
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => true,
            'message' => $status['mode'],
            'order_id' => json_decode("{}")
          ], REST_Controller::HTTP_OK);
        }
        // $this->session->set_flashdata('request_msg', "$status[msg]");
        // if ($status['mode'] == 'online') {
        //   redirect('/makepayment');
        // } else {
        //   $subject="Your Order";
        //   $data1='Your Cash On Delivery Order Placed Successfully !!'."<br>";
        //   $data2='Order Tracking: A link to track order'."<br>";
        //   $data3= 'Track here: &nbsp;'.'<a href="'.base_url('website/myorders').'">'.'&nbsp;bhatiadisc.com/orders'.'</a>';
        //   $emaildata=$data1.$data2.$data3;
        //   sendemail($email,$subject,$emaildata);
        //   // redirect('/');
        // }
      } else {
        $this->response([
          'status' => false,
          'message' => $status['msg'],
          'order_id' => json_decode("{}")
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting all required detail !",
        'order_id' => json_decode("{}")
      ], REST_Controller::HTTP_OK);
    }
  }

  public function customeraddress_post($token = NULL)
  {
    $data = $this->input->post();
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $addresslist = $this->Api_model->getall_customer_addresslimit5(array('t1.status' => '1', 't1.cust_id' => $user['customer_logid']), 'all');
    if (!empty($addresslist)) {
      $this->response([
        'status' => true,
        'message' => "Customer Privious Order Address list!",
        'cust_address_resp' => $addresslist,
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => "No Any previous Order Address!",
        'cust_address_resp' => $addresslistt = array(),
      ], REST_Controller::HTTP_OK);
    }
  }

  public function orderlist_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    // $allorderdata = $this->db->order_by('id','desc')->get_where('order', array('cust_id' => $user['id'], 'status' => '1'))->result_array();
    // $allorderdata = $this->Api_model->getorderlist(array('t1.cust_id' => $user['customer_logid'], 't1.status' => '1'));
    $allorderdata = $this->Api_model->getorderlist(array('t1.cust_id' => $user['cdetail_id'], 't1.status' => '1'));

    if (!empty($allorderdata)) {
      $this->response([
        'status' => true,
        'message' => "Order Product list!",
        'orderlist_resp' => $allorderdata
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => true,
        'message' => "Order list Empty!",
        'orderlist_resp' => $allorderdata = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function orderdetailcust_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    if (!empty($data['order_id'])) {

      $orderdetails = $this->Api_model->getorder_detail2(array('t1.order_id' => $data['order_id'], 't1.status' => '1'), 'all');
      if (!empty($orderdetails)) {
        $this->response([
          'status' => true,
          'message' => "Order Products!",
          'orderdetail_resp' => $orderdetails
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => true,
          'message' => "No any product in this order!",
          'orderdetail_resp' => $orderdetail = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => true,
        'message' => "No getting request detail!",
        'orderdetail_resp' => $orderdetail = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function relatedproducts_post()
  {
    $data = $this->input->post();
    if (!empty($data['prod_id'])) {
      $prod_id = $data['prod_id'];
    } else {
      $prod_id = 1;
    }

    if (!empty($data['subcat_id']) && !empty($data['cat_id'])  && !empty($prod_id)) {
      $res = $this->Api_model->getall_productdata(array('t1.id !=' => $prod_id, 't1.status' => '1', 't1.publish_status' => '1', 't1.subcat_id' => $data['cat_id'], 't1.lowcat_id' => $data['subcat_id'], 't5.status' => '1'), 'all', '', array('t1.product_name', 'asc'), "");
      // $res = $this->Api_model->getall_productdataonline(array('t1.id !='=>$prod_id,'t1.cat_id'=>$data['cat_id'],'t1.subcat_id'=>$data['subcat_id'],'t1.lowcat_id'=>$data['lowcat_id'],'t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1'), 'all', array(), array(), array('t1.id'), '12', array());
      if (!empty($res)) {
        $this->response([
          'status' => true,
          'message' => "Product Details!",
          'products_resp' => $res
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Unable to load Products!",
          'products_resp' => $m = array()
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting requesting detail!",
        'products_resp' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function allproducts_post()
  {
    $res = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1',  't5.status' => '1'), 'all', '', array('t1.product_name', 'asc'), "");
    if (!empty($res)) {
      $this->response([
        'status' => true,
        'message' => "Products!",
        'allproducts_resp' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => "Unable to load Products!",
        'allproducts_resp' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function updateprof_ile_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    // print_r($user);die;
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in",
        'prof_updateres' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
    // print_r($user);die;
    $detail_id = $user['detail_id'];
    $data = $this->input->post();
    if (!empty($data['name']) && !empty($data['email']) && !empty($data['address'])) {
      $upload_path = './assets/uploads/user/';
      $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if ($_FILES['image']['name'] != '') {
        $upload_camera = upload_file("image", $upload_path, $allowed_types, time());
        if ($upload_camera != '') {
          $data['image_path'] = $upload_camera['path'];
        }
      }

      $res = $this->Api_model->updateprod($data, $detail_id);
      if ($res == true) {
        $user = $this->Api_model->verify_token($token);
        $res2 = array('name' => $user['name'], 'email' => $user['email'], 'address' => $user['address'], 'image_path' => $user['image_path'], 'mobile' => $user['mobile_no']);
        $this->response([
          'status' => true,
          'message' => "Updated Successfully!",

          'prof_updateres' => $res2
        ], REST_Controller::HTTP_OK);
      } else {
        $res2 = array('name' => $user['name'], 'email' => $user['email'], 'address' => $user['address'], 'image_path' => $user['image_path'], 'mobile' => $user['mobile_no']);
        $this->response([
          'status' => false,
          'message' => "Not Updated!",

          'prof_updateres' => $res2
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not Getting all details!",
        'prof_updateres' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
  }

  public function registor_shop_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in",
        'reg_res' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $sres = array();
    unset($data['token']);
    if (!empty($data['partner_name']) && !empty($data['shop_name']) && !empty($data['password']) && !empty($data['mobile'])) {
      $shop_name = $data['shop_name'];
      unset($data['shop_name']);
      $data['name'] = $shop_name;
      $data['shop_id'] = $user['shop_id'];
      $result = $this->Api_model->save_shopdetail($data, $user['id']);
      if ($result['status'] == true) {
        $formd = $result['formd'];

        $sres['partner_name'] = $formd['partner_name'];
        $sres['shop_name'] = $formd['name'];
        $sres['password'] = $formd['password'];
        $sres['mobile'] = $formd['mobile'];
        $sres['email'] = $formd['email'];

        $this->response([
          'status' => true,
          'message' => $result['msg'],
          'reg_res' => $sres
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => $result['msg'],
          'reg_res' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not Getting all details !!",
        'reg_res' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
  }

  //   1) List of Phlebotomists (Sample collector) in Admin;
  // 2) Login Animation
  // 3) EMR will have three parts:
  // 3.1) Prescriptions
  // 3.2) Lab Investigation Reports
  // 3.3) Health Analytics
  // 4) After selection of lab, the user will have option for Lab visit or home collection. The option for Home collection,
  //  address for collection (home) needs to be filled in along with Mobile No. It will be 
  //  defaulted from Profile with an option to change either or both the address and mobile no. 
  //  with the optiomn to save the changed address as an additional address or just time one-time use..

  // 5) Option for lab visit or home will appear as selection for "Mode for sample delivery" 
  // after selection of lab and tests: a) Lab visit and b) Home Collection instead to two different sub-tabs under 
  // "Test".+

  // ,'t1.shop_id'=>1

  public function franchiseall_prods_post()
  {
    $data = $this->input->post();
    $where = array('t1.status' => '1', 't1.publish_status' => '1', 't5.status' => '1', 't1.shop_id !=' => 1);
    // array('t1.status' => '1', 't1.publish_status' => '1', 't1.subcat_id' => $val['id'], 't5.status'=>'1','t1.shop_id'=>1), 'all', '', array(),"")
    $res = $this->Api_model->getall_productdata($where, 'all', '', array(), "");
    if ($res == true) {
      $this->response([
        'status' => true,
        'message' => 'Franchise Products !',
        'franchise_res' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'Franchise Product unavailable !',
        'franchise_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
  }

  public function shopaddhaar_reg_post($token = NULL)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    unset($data['token']);

    $upload_path = './assets/uploads/docshop/';
    $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
    if ($_FILES['front_aimg']['name'] != '') {
      $upload_camera = upload_file("front_aimg", $upload_path, $allowed_types, time());
      if ($upload_camera != '') {
        $data['front_aimg'] = $upload_camera['path'];
      }
    }
    if ($_FILES['back_aimg']['name'] != '') {
      $upload_camera = upload_file("back_aimg", $upload_path, $allowed_types, time());
      if ($upload_camera != '') {
        $data['back_aimg'] = $upload_camera['path'];
      }
    }

    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {
      if ($_FILES['back_aimg']['name'] != "" && $_FILES['front_aimg']['name'] != "" && !empty($data['aadhar_card'])) {
        // $this->db->update('shopdetail',)
        $res = $this->Api_model->saveaddharra($data);
        if ($res == true) {
          $this->response([
            'status' => true,
            'message' => 'Aadhaar Detail Saved Succesfully!'
          ], REST_Controller::HTTP_OK);
        } else {
          $this->response([
            'status' => true,
            'message' => 'Aadhaar Daetail Not Saved!',
          ], REST_Controller::HTTP_OK);
        }
      } else {
        $this->response([
          'status' => false,
          'message' => 'Please fill all details!',
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Something went Wrong!',
      ], REST_Controller::HTTP_OK);
    }
  }

  public function pan_reg_post($token = NUll)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {

      $upload_path = './assets/uploads/docshop/';
      $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if ($_FILES['pan_img']['name'] != '') {
        $upload_camera = upload_file("pan_img", $upload_path, $allowed_types, time());
        if ($upload_camera != '') {
          $data['pan_img'] = $upload_camera['path'];
        }
      }
      unset($data['token']);
      $res = $this->Api_model->savepandetail($data);
      if ($res === true) {
        $this->response([
          'status' => true,
          'message' => 'Pancard Detail Saved Succesfully!'
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Pancard Detail Not Saved,Try Agian!'
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Something went Wrong!',
      ], REST_Controller::HTTP_OK);
    }
  }
  public function fssaino_reg_post($token = NUll)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {

      $upload_path = './assets/uploads/docshop/';
      $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if ($_FILES['food_licence_img']['name'] != '') {
        $upload_camera = upload_file("food_licence_img", $upload_path, $allowed_types, time());
        if ($upload_camera != '') {
          $data['food_licence_img'] = $upload_camera['path'];
        }
      }
      unset($data['token']);
      $res = $this->Api_model->saveflicensedetail($data);
      if ($res === true) {
        $this->response([
          'status' => true,
          'message' => 'Food License Detail Saved Succesfully!'
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Food License Detail Not Saved,Try Agian!'
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Something went Wrong!',
      ], REST_Controller::HTTP_OK);
    }
  }

  public function gst_reg_post($token = NUll)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {

      $upload_path = './assets/uploads/docshop/';
      $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if ($_FILES['gst_img']['name'] != '') {
        $upload_camera = upload_file("gst_img", $upload_path, $allowed_types, time());
        if ($upload_camera != '') {
          $data['gst_img'] = $upload_camera['path'];
        }
      }
      unset($data['token']);
      $res = $this->Api_model->savegstdetail($data);
      if ($res === true) {
        $this->response([
          'status' => true,
          'message' => 'GST Detail Saved Succesfully!'
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'GST Detail Not Saved,Try Agian!'
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Something went Wrong!',
      ], REST_Controller::HTTP_OK);
    }
  }

  public function banks_post()
  {
    $res = $this->db->get_where('banks', array('status' => 1))->result_array();
    if ($res == true) {
      $this->response([
        'status' => true,
        'message' => 'Banks !',
        'bank' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'Unable to load Bank list!',
        'bank' => $res = array()
      ], REST_Controller::HTTP_OK);
    }
  }


  public function bankdetail_reg_post($token = NUll)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }

    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {

      $upload_path = './assets/uploads/docshop/';
      $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if ($_FILES['passbook_img']['name'] != '') {
        $upload_camera = upload_file("passbook_img", $upload_path, $allowed_types, time());
        if ($upload_camera != '') {
          $data['passbook_img'] = $upload_camera['path'];
        }
      }
      unset($data['token']);
      $res = $this->Api_model->savebankdetaildetail($data);
      if ($res === true) {
        $this->response([
          'status' => true,
          'message' => 'Bank Detail Saved Succesfully!'
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Bank Detail Not Saved,Try Agian!'
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Something went Wrong!',
      ], REST_Controller::HTTP_OK);
    }
  }

  public function addressshop_reg_post($token = NUll)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {

      // $upload_path = './assets/uploads/docshop/';
      // $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      // if ($_FILES['passbook_img']['name'] != '') {
      //   $upload_camera = upload_file("passbook_img", $upload_path, $allowed_types, time());
      //   if ($upload_camera != '') {
      //     $data['passbook_img'] = $upload_camera['path'];
      //   }
      // }
      unset($data['token']);
      $res = $this->Api_model->saveaddressdetail($data);
      if ($res === true) {
        $this->response([
          'status' => true,
          'message' => 'Address Detail Saved Succesfully!'
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => 'Address Detail Not Saved,Try Agian!'
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Something went Wrong!',
      ], REST_Controller::HTTP_OK);
    }
  }

  public function getyourlogincredential_post($token = NUll)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in",
        'login_credential' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    $Res = $this->db->get_where('users', array('id' => $user['shop_id']))->row_array();
    $data['shopd_id'] = $Res['row_id'];
    if ($Res == true && !empty($data['shopd_id'])) {
      $sdetail = $this->db->get_where('shopdetail', array('id' => $data['shopd_id']))->row_array();
      if (empty($sdetail['name'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your shop name!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      }


      if (empty($sdetail['pan_card']) && empty($sdetail['pan_img'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your Pancard Detail!!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      } elseif (empty($sdetail['licence_no']) && empty($sdetail['licence_no'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your License Detail!!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      } elseif (empty($sdetail['back_aimg']) && empty($sdetail['back_aimg']) &&  empty($sdetail['aadhar_card'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your Aadhaar Detail!!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      } elseif (empty($sdetail['bank_id']) && empty($sdetail['branch'])  && empty($sdetail['ifsc'])   && empty($sdetail['acc_no'])  && empty($sdetail['acc_name'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your Bank Detail!!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      } elseif (empty($sdetail['bank_id']) && empty($sdetail['branch']) && empty($sdetail['passbook_img'])  && empty($sdetail['ifsc'])   && empty($sdetail['acc_no'])  && empty($sdetail['acc_name'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your Bank Detail!!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      } elseif (empty($sdetail['gst_no']) && empty($sdetail['gst_img'])) {
        $this->response([
          'status' => false,
          'message' => 'Please update your GST Detail!!',
          'login_credential' => json_decode('{}')
        ], REST_Controller::HTTP_OK);
      } else {
        $this->load->helper('sms');
        // https://demo.brightcodeapp.com/littlechilliesnew/
        $subject = "Franchise Login Detail By Little Chilli:";
        $emaildata = "Login Id:" . $sdetail['mobile'] . "<br>";
        $emaildata .= "Password:" . $sdetail['password'] . "<br><br>";
        $emaildata .= "Login Url:https://demo.brightcodeapp.com/littlechilliesnew/admin/ <br>Don't Share Login Credentail with Any One!!<br><br>";
        $emaildata .= "Thank You<br>";
        $emaildata .= "Team Little Chilli<br>";
        // $sender = "From:Info@shivimart.com";
        // mail($email, $subject, $message, $sender);
        $email = $sdetail['email'];
        $send = sendemail($email, $subject, $emaildata);
        $res['email'] = $sdetail['email'];
        $res['login_id'] = $sdetail['mobile'];
        $res['password'] = $sdetail['password'];
        $res['login_url'] = "https://demo.brightcodeapp.com/littlechilliesnew/admin/";

        $this->response([
          'status' => true,
          'message' => 'Login Detail Send to Your Registered Email!',
          'login_credential' => $res

        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => 'Address Detail Not Saved,Try Agian!',
        'login_credential' => json_decode('{}')
      ], REST_Controller::HTTP_OK);
    }
  }

  public function bannerimg_post()
  {
    $res = $this->db->get_where('banner', array('status' => 1))->result_array();
    if (!empty($res)) {
      $this->response([
        'status' => true,
        'message' => 'Banner Images',
        'banner_res' => $res

      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'No Banner Available!',
        'banner_res' => $res = array()

      ], REST_Controller::HTTP_OK);
    }
  }
  public function bannertwo_post()
  {
    $res = $this->db->get_where('bannertwoapp', array('status' => 1))->result_array();
    if (!empty($res)) {
      $this->response([
        'status' => true,
        'message' => 'Banner Images',
        'bannertwo_res' => $res

      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'No Banner Available!',
        'bannertwo_res' => $res = array()

      ], REST_Controller::HTTP_OK);
    }
  }

  // products_bysubcat
  public function bestsellingprod_post()
  {
    $data = $this->input->post();
    // $filterpoint['cat_id'] = $data['cat_id'];
    // $filterpoint['subcat_id'] = $data['subcat_id'];
    // $filterpoint['shop_id'] = $data['shop_id'];
    // if (!empty($filterpoint['cat_id']) &&  !empty($filterpoint['subcat_id']) && !empty($filterpoint['shop_id'])) {
    $productdata = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't5.status' => '1', 't1.shop_id' => 1, 't1.bstselling_status' => 1), 'all', '', array('t1.bs_adddate', 'desc'), "");
    if (!empty($productdata)) {
      $this->response([
        // 'status' => false,
        'status' => true,
        'message' => 'Best Selling Products!',
        'bestsellprod_res' => $productdata
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'NO Products !',
        'bestsellprod_res' => $m = array()
      ], REST_Controller::HTTP_OK);
    }
    // } else {
    //   $this->response([
    //     'status' => false,
    //     'message' => 'Please Select Shop !',
    //     'product_res' => $m = array()
    //   ], REST_Controller::HTTP_OK);
    // }

  }

  public function paymentmethod_post()
  {
    $Res = $this->db->get_where('paymentmethod')->result_array();
    if ($Res == true) {
      $this->response([
        'status' => true,
        'message' => 'Payment Method',
        'pmethod_res' => $Res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => 'No Any Payment Method !!',
        'pmethod_res' => $Res = array()
      ], REST_Controller::HTTP_OK);
    }

    // INSERT INTO `sm_rating` (`rate`, `product_id`, `comment`, `cuserid`, `name`, `created_at`, `status`) VALUES ('3', '6', 'test', '33', 'Nirmal Kumar', '2023-02-10 15:30:43', 1)


  }

  public function save_rating_post($token = null)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in",
        // 'login_credential'=>"{}"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    unset($data['token']);
    $data['cuserid'] = $user['customer_logid'];
    $data['name'] = $user['name'];
    $data['created_at'] = date('Y-m-d H:i:s');
    $data['status'] = 2;
    if (!empty($data['comment']) && !empty($data['product_id'])) {
      $Res = $this->db->insert('rating', $data);
      if ($Res == true) {
        $this->response([
          'status' => true,
          'message' => "Rated Successfully!!",
          // 'login_credential'=>"{}"
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "Try Again!!",
          // 'login_credential'=>"{}"
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Please enter comment!!",
        // 'login_credential'=>"{}"
      ], REST_Controller::HTTP_OK);
    }
  }
  // $review = $this->db->order_by('created_at', 'DESC')->get_where('rating', array('product_id' => $productdata['id'],'status'=>2))->result();

  public function rating_prodwise_post()
  {
    $data = $this->input->post();
    if ($data['prod_id']) {
      $review = $this->db->order_by('created_at', 'DESC')->get_where('rating', array('product_id' => $data['prod_id'], 'status' => 2))->result();
      if ($review == true || !empty($review)) {
        $this->response([
          'status' => true,
          'message' => "Reviews!!",
          'review' => $review
        ], REST_Controller::HTTP_OK);
      } else {
        $this->response([
          'status' => false,
          'message' => "no any review!!",
          'review' => $review = array()
          // 'login_credential'=>"{}"
        ], REST_Controller::HTTP_OK);
      }
    } else {
      $this->response([
        'status' => false,
        'message' => "Not getting Product detail!!",
        'review' => $review = array()
        // 'login_credential'=>"{}"
      ], REST_Controller::HTTP_OK);
    }
  }

  public function deliveryfree_on_post()
  {
    $res = $this->db->get_where('deliveryamt', array('id' => 1))->row_array();
    if ($res == true) {
      $this->response([
        'status' => true,
        'message' => "Delivery Free On !!",
        'amount_detail' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => true,
        'message' => "No Free Delivery !!",
        'amount_detail' => ""
      ], REST_Controller::HTTP_OK);
    }
  }

  public function deliverywithinmsg_on_post()
  {
    $res = $this->db->get_where('deliverywithin', array('id' => 1))->row_array();
    if ($res == true) {
      $this->response([
        'status' => true,
        'message' => "Delivery Free On !!",
        'delivery_withinmsg' => $res
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => true,
        'message' => "No Free Delivery !!",
        'delivery_withinmsg' => json_decode("{}")
      ], REST_Controller::HTTP_OK);
    }
  }

  public function cancelorder_post($token = null)
  {
    if ($token === NULL) {
      $token = $this->post('token');
    }
    $user = $this->Api_model->verify_token($token);
    if ($token === NULL || $token == "" || empty($user) || !is_array($user)) {
      $this->response([
        'status' => false,
        'message' => "User not logged in",
        // 'login_credential'=>"{}"
      ], REST_Controller::HTTP_OK);
    }
    $data = $this->input->post();
    unset($data['token']);
    $order_id = $data['order_id'];
    $Res = $this->db->update('order', array('status' => 0), array('id' => $order_id));
    if ($Res == true) {
      $this->response([
        'status' => true,
        'message' => "Order Canceled !!",
        // 'login_credential'=>"{}"
      ], REST_Controller::HTTP_OK);
    } else {
      $this->response([
        'status' => false,
        'message' => "Try Again!!",
        // 'login_credential'=>"{}"
      ], REST_Controller::HTTP_OK);
    }
  }
}
