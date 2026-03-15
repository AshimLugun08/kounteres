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
  public function index()
  {
    if ($_SERVER['REQUEST_SCHEME'] != 'https' && $_SERVER['HTTP_HOST'] != 'localhost') {
      redirect('/');
    }
    $data['title'] = "Home";

    $this->load->view('website/top_section', $data);
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];

    // $categorylist = $this->Master_model->getall_category_from_webdesignup();  
    $categorylist = $this->Master_model->getall_subcategoryup();  
    // echo PRE;
//     Array
// (
//     [0] => Array
//         (
//             [id] => 1
//             [cat_id] => 2
//             [subcat_id] => 
//             [design_type] => poundingmasala
//             [publish_status] => 1
//             [status] => 1
//             [catname] => Home Made Pickle
//             [catslug] => home-made-pickle-5
//         )

// )

// [id] => 1
// [cat_id] => 46
// [type] => simple
// [name] => PoundingG
// [image_path] => /assets/images/admin/subcategory/1673951199.png
// [slug] => poundingg
// [shop_id] => 1
// [added_on] => 2023-01-18 16:35:50
// [status] => 1
    // print_r($categorylist);die;

   
      $cattree = array();
      if(!empty($categorylist)){
        foreach($categorylist as $maincat){
           $categoryproducts = $this->Master_model->getall_productdataonline(array('t1.subcat_id'=>$maincat['id'],'t2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id,'t1.publish_status'=>'1'),'all','',array(),array('t1.id'),'',array());
          // $categoryproducts = $this->Master_model->getall_productdataonline(array('t1.cat_id'=>$maincat['cat_id'],'t2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id,'t1.publish_status'=>'1'),'all','',array(),array('t1.id'),'',array());
    
          $showcategory_products = array_slice( array_reverse($categoryproducts),0,25);
          $maincat['catproducts'] = $showcategory_products;
          $subcat = $this->Master_model->getall_subcategory(array('t1.status'=>'1','t1.cat_id'=>$maincat['cat_id']),'all');
          if(!empty($categoryproducts)){ $subcatproduct = array();
            foreach($categoryproducts as $key=>$cp){
              foreach($subcat as $key2=>$sc){
                  $p_subcat = $cp['subcat_id'];
                  // $p_subcat_array = $p_subcat;
                  if($sc['id']==$p_subcat){
                    $subcat[$key2]['products'][]  = $cp;
                  }                    
              }
            }              
          }
          $maincat['subcat'] = $subcat;
          $cattree[] = $maincat;
          
        }
      }    
      // echo PRE;
      // print_r( $cattree);die;
      $data['categorytree'] = $cattree; 

      
    $offerarea = $this->Master_model->getall_offer(array('status' => '1'), 'all');
    $categorydetails = $this->Master_model->getall_category(array('status' => '1'), 'all');
    $categorys = $this->Master_model->getall_subcategoryup(array('status' => '1'), 'all');
    $brand_list = $this->Master_model->getall_brand(array('t1.status' => '1'), 'all');


  
    $data['categorydata'] = $categorydetails;
    $data['categorys'] = $categorys;
    $data['banner']=$this->db->get_where('banner',array('status'=>1))->result_array();
    // print_r('m');
    $data['bestsellingprod']= $this->Master_model->getall_productdataonline(array( 't1.shop_id' => $sess_shop_id,'t1.publish_status'=>'1','t1.bstselling_status'=>'1'),'all','',array('t1.bs_adddate', 'desc'),array(),array(),array());
    $data['franchiseprod']= $this->Master_model->getall_productdataonline(array( 't1.shop_id !=' => $sess_shop_id,'t1.publish_status'=>'1'),'all','',array('t1.id', 'desc'),array(),array(),array());
    // 
    $data['littleprod']= $this->Master_model->getall_productdataonline(array( 't1.shop_id ' => $sess_shop_id,'t1.publish_status'=>'1'),'all','',array('t1.id', 'desc'),array(),array(),array());
    //  echo $this->db->last_query();die;
//     echo PRE;
//     print_r($data['bestsellingprod']);die;
    $data['shoplist'] = $this->Master_model->getall_shopdetail(array('status'=>'1','block'=>'0'),'all');
    // print_r($data['shoplist']);die;
    // $data['brandlist'] = $brand_list;
    $this->load->view('website/index', $data);
  }
  public function ajax_setshop_session()
  {
    $sid = $this->input->post('shopid');
    $shopdata = $this->Master_model->getall_shopdetail(array('status' => '1', 'id' => $sid), 'single');
    $sh_session = array('id' => $shopdata['id'], 'name' => "$shopdata[name]");

    $this->session->set_userdata('shop_session', $sh_session);
    echo "1";
  }
  public function seller_form(){
    $data['title']="Become a Seller";
    $bank=$this->db->get_where('banks')->result_array();
    if(!empty($bank)){ $bank_option = array(''=>'-- Select Bank --');
        foreach($bank as $b){
            $bank_option[$b['id']] = "$b[name]"; 
        }
    }
    $data['bank_option']=$bank_option;

    $state=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
    if(!empty($state)){ $state_option = array(''=>'-- Select State --');
        foreach($state as $st){
            $state_option[$st['id']] = "$st[name]"; 
        }
    }
   
    $data['state_option']=$state_option;
    $district_option = array();
    $district_option="-- Select District --";
    $data['distirct_option']=$district_option;
    $data['postoffice_option']=array(''=>'-- Select Post Office --');
    $this->load->view('website/top_section', $data);
    $this->load->view('website/seller_form',$data);

  }
  public function delivery_form(){
    $data['title']="Become a Delivery Boy";
   $data['statelist']=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
    $data['districtlist']=$this->Master_model->getall_district(array('type'=>'district','status'=>'1'),'all');
    $data['desg'] = $this->Inv_model->getdata('designation');
    $this->load->view('website/top_section', $data);
    $this->load->view('website/delivery_form',$data);


    // $this->db->select('t1.*,t2.price,t2.contest_from,t2.contest_to,t2.user_limit,t2.stock_limit,t1.stock_symbol,t1.status,t1.contest_id,t3.id as us_id,t2.team_limit,t2.contest_name');
		// $this->db->from('team as t1');
		// $this->db->join('contest as t2', 't1.contest_id=t2.id', 'left');
		// $this->db->join('register as t3', 't1.user_id=t3.id', 'left');
		// $this->db->join('contest_over as t4', 't1.contest_id=t4.contest_id');
		// $this->db->join('payment as t5', 't1.user_id=t5.user_id AND t1.contest_id=t5.contest_id', 'left');
		// $this->db->where(array('t2.status' => 1, 't1.status' => 1, 'contest_to <=' => date('Y-m-d')));
		// $this->db->group_by('t1.contest_id');
		// $qry = $this->db->get();

    #1064 - You have an error in your SQL syntax;
    //  check the manual that corresponds to your MySQL server version 
    // for the right syntax to use near ' `t2`.`price`, `t2`.`contest_from`, `t2`.`contest_to`, `t2`.`user_limit`, `t2`.`' at line 1

  }
  public function add_delivery()
  {
    $data = $this->input->post();
        $upload_path = './assets/uploads/staff/';  
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if($_FILES['upload_aadhaar_front']['name'] !=''){  
        $upload_aadhaar_front = upload_file("upload_aadhaar_front", $upload_path, $allowed_types, time());
        if ($upload_aadhaar_front !='') {
          $data['upload_aadhaar_front'] = $upload_aadhaar_front['path'];
        }
      }
       if($_FILES['upload_aadhaar_back']['name'] !=''){
        $upload_aadhaar_back = upload_file("upload_aadhaar_back", $upload_path, $allowed_types, time());
        if ($upload_aadhaar_back !='') {
          $data['upload_aadhaar_back'] = $upload_aadhaar_back['path'];
        }
      }
      if($_FILES['upload_licence']['name'] !=''){
        $upload_licence = upload_file("upload_licence", $upload_path, $allowed_types, time());
        if ($upload_licence !='') {
          $data['upload_licence'] = $upload_licence['path'];
              }
            }
      if($_FILES['picture']['name'] !=''){
        $picture = upload_file("picture", $upload_path, $allowed_types, time());
        if ($picture !='') {
          $data['picture'] = $picture['path'];
              }
            }
      if($_FILES['upload_vechicle_card']['name'] !=''){
        $upload_vechicle_card = upload_file("upload_vechicle_card", $upload_path, $allowed_types, time());
        if ($upload_vechicle_card !='') {
          $data['upload_vechicle_card'] = $upload_vechicle_card['path'];
              }
            }
            if(!empty($this->session->userdata('user'))){
               $userid = $this->session->userdata('user');
               $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
               $shop_id = $shopdetails['id'];
               $data['shop_id'] = $shop_id;
            }else{
              $data['shop_id'] = 1;
            }
     unset($data['addstaff']);
      $run = $this->db->insert('staff', $data);
    
      $insertid = $this->db->insert_id();
     
    $password = $data['password'];
    $role=3;
    $salt = random_string('alnum', 16);
    $data['salt'] = $salt;
    $date = date('Y-m-d H:i:s');
    $enc_password = md5($password . SITE_SALT . $salt);
 $userInsertData = array(
                    'username' => $data['name'], 'mobile' => $data['mobile'], 'name' => $data['name'], 'email' => $data['email'],
                    'password' => $enc_password, 'vp' => $password, 'role' => $role, 'salt' => $salt, 'refer_table' => 'staff', 'row_id' => $insertid, 'created_on' => $date, 'status' => '1');
                $finalstatus = $this->db->insert('users', $userInsertData);
      $notice = $this->db->insert('notice',array('shop_id'=>$data['shop_id'],'role'=>'deliveryboy','message'=>'New Delivery Boy Added'));

    if ($run == true && $finalstatus == true && $notice == true) {
      $this->session->set_flashdata('msg', "Delivery Boy Added Successfully");
    } else {
      $this->session->set_flashdata('err_msg', "Error");
    }
    redirect('website/delivery_form');
  }
  public function save_seller(){
  $postdata = $this->input->post();
        $upload_path = './assets/uploads/merchant/';  
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';

        if ($_FILES['gst_img']['name'] != '') {
          $upload_camera = upload_file("gst_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['gst_img'] = $upload_camera['path'];
          }
        }
        // print_r($postdata['gst_img']);die;
       
        if ($_FILES['food_license_img']['name'] != '') {
          $upload_camera = upload_file("food_license_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['food_licence_img'] = $upload_camera['path'];
          }
        }

        if ($_FILES['front_aimg']['name'] != '') {
          $upload_camera = upload_file("front_aimg", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['front_aimg'] = $upload_camera['path'];
          }
        }

        if ($_FILES['back_aimg']['name'] != '') {
          $upload_camera = upload_file("back_aimg", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['back_aimg'] = $upload_camera['path'];
          }
        }
    
        if ($_FILES['pan_img']['name'] != '') {
          $upload_camera = upload_file("pan_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['pan_img'] = $upload_camera['path'];
          }
        }

        if ($_FILES['passbook_img']['name'] != '') {
          $upload_camera = upload_file("passbook_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['passbook_img'] = $upload_camera['path'];
          }
        }

        
      if($_FILES['upload_camera']['name'] !=''){  
        $upload_camera = upload_file("upload_camera", $upload_path, $allowed_types, time());
        if ($upload_camera !='') {
          $postdata['upload_camera'] = $upload_camera['path'];
        }
      }
       if($_FILES['upload_image']['name'] !=''){
        $upload_image = upload_file("upload_image", $upload_path, $allowed_types, time());
        if ($upload_image !='') {
          $postdata['upload_image'] = $upload_image['path'];
        }
      }
      if($_FILES['upload_pdf']['name'] !=''){
        $upload_pdf = upload_file("upload_pdf", $upload_path, $allowed_types, time());
        if ($upload_pdf !='') {
          $postdata['upload_pdf'] = $upload_pdf['path'];
              }
            }
  $checkpincode=$this->Master_model->getall_city(array('pincode'=>$postdata['pincode'],'district_id'=>$postdata['district_id'],'status'=>'1'),'single');
  if(empty($checkpincode)){
      $this->session->set_flashdata('request_err_msg',"Address Detail Incorrect !!");
      redirect('admin/shop/shoplist'); 
  }
  unset($postdata['addshop']);
  if(empty($postdata['name']) || empty($postdata['shop_address']) || empty($postdata['pincode']) || empty( $postdata['postoffice_id']) || empty($postdata['username']) || empty($postdata['password']) || empty($postdata['mobile']) || empty($postdata['email'])){
        $this->session->set_flashdata('request_err_msg',"Please Fill All The Required Feilds !!");
        redirect('admin/shop/shoplist');    
  }
  // echo PRE;
  // print_r($postdata);die;
  $result = $this->Master_model->save_shopdetail($postdata);
  if($result['status'] == true){
      $this->session->set_flashdata('request_msg',"Form Submitted Successfully !!");
  }else{
      $this->session->set_flashdata('request_err_msg',"Please try Again !!");
  }
  redirect('website/seller_form');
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
public function removecoupon(){
  $coupon = $this->input->post();
  $query0= $this->db->get_where('gift',array('couponcode'=>$coupon['coupon']))->row_array();
  $_SESSION['coupon_id'] = $query0['id'];
  $query = $this->db->update('gift',array('status'=>'0'),array('couponcode'=>$coupon['coupon']));
  if($query == true){
    echo 1;
  }else{
    echo 0;
  }
 
}

public function ajax_pincodedata(){
    $pincode=$this->input->post('pincode');
    $singledata=$this->Master_model->getall_city(array('pincode'=>$pincode,'type'=>'city','status'=>'1'),'single');
    $postoffice=$this->Master_model->getall_city(array('pincode'=>$pincode,'type'=>'city','status'=>'1'),'all');
    
    $option=array();
    $option['single']=$singledata;
   
    $postoffice_option = array();
    $postoffice_option ="";
    if(!empty($postoffice)){ 
        foreach($postoffice as $data){
            $postoffice_option .="<option value='".$data['id']."'>".$data['name']."</option>";
           }
        }
        $option['postoffice']= $postoffice_option;
    echo json_encode($option);
    
}
  public function ajax_getall_shopdetail()
  {
    $loc_id = $this->input->post('loc_id');
    $shopdata = $this->Master_model->getall_shopdetail(array('status' => '1','location_id' =>$loc_id), 'all');
    $option=array();
    $option='<option value="" selected disabled>--Select Nearby Shop--</option>';
    foreach($shopdata as $shop){
      $option.='<option value="'.$shop['id'].'">'.$shop['name'].'</option>';
    }
    echo json_encode($option);
  }
  public function ajax_checkpin(){
    $pincode  = $this->input->post('pincode');
    $role = $this->input->post('role');
    $shop_id = $this->input->post('shopid');
    $query = $this->db->get_where('productpincode',array('shop_id'=>$shop_id,'pincode'=>$pincode))->row_array();
    echo json_encode($query);
  }

  public function category_view()
  {
    $time1 = microtime(true);
    $slug = $this->uri->segment('2');
   

    $category_data = $this->Master_model->getall_category(array('status' => '1', 'slug' => $slug), 'single');
    if (empty($category_data)){
      redirect('/');
    }
    $cat_id = $category_data['id'];
    $brandlist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'brand'), 'all');
    $subcatlist_data = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'simple'), 'all');
    // $quantitylist = $this->Master_model->getall_quantity(array('t1.cat_id' => $cat_id, 't1.status' => '1'), 'all');

    
    
    $data['title'] = "$category_data[name]";
    $data['breadcrumb'] = array('/' => 'Home', "0" => "$category_data[name]");
    // $data['quantitylist'] = $quantitylist;
    $data['brandlist'] = $brandlist;

    $data['category'] = $category_data;
    $data['subcatlist'] = $subcatlist_data;
    $this->load->view('website/top_section', $data);
    $this->load->view('website/category_product');
  }
  // public function lowcategory()
  // {
  //   $id = $this->uri->segment('2');
  //   $slug = $this->uri->segment('3');

  //   $lowcategory_data = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't3.slug' => $slug), 'single');
    
    
  //   $data['lowcategory_data'] = $this->Master_model->getall_lowcategory(array('t1.status' => '1', 't1.subcat_id' => $id), 'all');


  //   if (empty($lowcategory_data)) {
  //     redirect('/');
  //   }
  //   $data['title'] = "$lowcategory_data[name] - $lowcategory_data[subcatname] - $lowcategory_data[catname]";
  //   $data['lowcategory'] = $lowcategory_data;
  //   $data['breadcrumb'] = array('/' => 'Home', "cat/$lowcategory_data[catslug]" => "$lowcategory_data[catname]", "lowcategory/$lowcategory_data[subcat_id]/$lowcategory_data[subcatslug]" => "$lowcategory_data[subcatname]");

  //   $data['subcat_id'] = $lowcategory_data['subcat_id'];
  //   $this->load->view('website/top_section', $data);
  //   $this->load->view('website/lowcategory');
  // }
    public function lowcategory()
  {
    // print_r("hdgfjrehgjkre");die;
 
    $slug = $this->uri->segment('2');
    $lowcategory_data = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1', 't3.id' => $slug), 'single');
    // $lowcategory_data = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1', 't3.slug' => $slug), 'single');
    // print_r(  $lowcategory_data);die;
    // $data['lowcategory_data'] = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1', 't1.subcat_id' => $id), 'all');

      $data['lowcategory_data'] = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1', 't3.id' => $slug), 'all');


    if (empty($lowcategory_data)) {
      redirect('/');
    }
    $data['title'] = "$lowcategory_data[name] - $lowcategory_data[subcatname] - $lowcategory_data[catname]";
    $data['lowcategory'] = $lowcategory_data;
    $data['breadcrumb'] = array('/' => 'Home', "cat/$lowcategory_data[catslug]" => "$lowcategory_data[catname]", "lowcategory/$lowcategory_data[subcat_id]/$lowcategory_data[subcatslug]" => "$lowcategory_data[subcatname]");

    $data['subcat_id'] = $lowcategory_data['subcat_id'];
    $this->load->view('website/top_section', $data);
    $this->load->view('website/lowcategory');
  }

  // public function category_view()
  // {
  //   $time1 = microtime(true);
  //   $slug = $this->uri->segment('2');
   

  //   $category_data = $this->Master_model->getall_category(array('status' => '1', 'slug' => $slug), 'single');
  //   if (empty($category_data)){
  //     redirect('/');
  //   }
  //   $cat_id = $category_data['id'];
  //   $brandlist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'brand'), 'all');
  //   $subcatlist_data = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'simple'), 'all');
   

    
    
  //   $data['title'] = "$category_data[name]";
  //   $data['breadcrumb'] = array('/' => 'Home', "0" => "$category_data[name]");

  //   $data['brandlist'] = $brandlist;

  //   $data['category'] = $category_data;
  //   $data['subcatlist'] = $subcatlist_data;
  //   $this->load->view('website/top_section', $data);
  //   $this->load->view('website/category_product');
  // }
  public function lowcategory_view()
  {
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];
    $slug = $this->uri->segment('2');
    // print_r($slug);die;
    $lowcategory_data = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1', 't1.slug' => $slug), 'single');
    if (empty($lowcategory_data)) {
      redirect('/');
    }
   
    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.lowcat_id' => $lowcategory_data['id'], 't1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id), 'all', $lowcategory_data['subcat_id'], array(), array('t1.id'), '', array());
    // echo PRE; print_r($allcategory_productlist);die;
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

   
    $this->load->view('website/top_section', $data);
    $this->load->view('website/lowcategory_product');
  }

  public function allproduct(){
    
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];

    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id), 'all', array(), array('t1.id'), '', array());
    $data['productlist'] = $allcategory_productlist;
    //     echo PRE;
    // print_r($allcategory_productlist);die;
   $this->load->view('website/top_section', $data);
   $this->load->view('website/allproduct.php');
  }
  public function catproduct(){
    $name = $this->uri->segment('3');
    $name = str_replace('%20', ' ', $name);
    // echo PRE;
    // print_r($name);die;
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];

    // $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t3.name'=>$name,'t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id), 'all', array(), array('t1.id'), '', array());
    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t4.name'=>$name,'t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id), 'all', array(), array('t1.id'), '', array());
    $data['productlist'] = $allcategory_productlist;
    //     echo PRE;
    // print_r($allcategory_productlist);die;
   $this->load->view('website/top_section', $data);
   $this->load->view('website/allproduct.php');
  }

  
  public function allproductshop($sess_shop_id){
    
    // $shop_data = $this->session->shop_session;
    // $sess_shop_id = $shop_data['id'];

    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1', 't1.shop_id' => $sess_shop_id), 'all', array(), array('t1.id'), '', array());
    $data['productlist'] = $allcategory_productlist;
    //     echo PRE;
    // print_r($allcategory_productlist);die;
   $this->load->view('website/top_section', $data);
   $this->load->view('website/allproduct.php');
  }

  
  public function allfranchiseprod(){
    
    // $shop_data = $this->session->shop_session;
    // $sess_shop_id = $shop_data['id'];

    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.shop_id !='=>'1','t1.prodtype' => 'product', 't1.publish_status' => '1', 't2.attr_primary' => '1'), 'all', array(), array(), '', array());
    $data['productlist'] = $allcategory_productlist;
    //     echo PRE;
    // print_r($allcategory_productlist);die;
   $this->load->view('website/top_section', $data);
   $this->load->view('website/allproduct.php');
  }
  public function littlechiliprod(){
    
    $shop_data = $this->session->shop_session;
    $sess_shop_id = $shop_data['id'];

    $allcategory_productlist = $this->Master_model->getall_productdataonline(array('t1.prodtype' => 'product', 't1.publish_status' => '1',  't1.shop_id' => $sess_shop_id), 'all', array(), array(), '', array());
    $data['productlist'] = $allcategory_productlist;
    //     echo PRE;
    // print_r($allcategory_productlist);die;
   $this->load->view('website/top_section', $data);
   $this->load->view('website/allproduct.php');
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
     
     $data['shop_id'] = $shop_data['id'];
   
    $sess_shop_id = $shop_data['id'];
    $product = $this->Website_model->get_product(array('status' => '1', 'md5(id)' => $pid, 'publish_status' => '1'), 'single');
    $product_variants = $this->Website_model->getall_product_shopping(array('md5(t1.id)' => $pid, 't2.attr_primary' => '1', 't2.status' => '1', 't1.shop_id' => $sess_shop_id), 'single', '', array(), array('t1.id'), '', array());
    //echo PRE;print_r($product_variants);die; 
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
      $data['prod_img'] = $this->db->get_where('productimage', array('md5(prod_id)' => $pid, 'status' => '1'))->result_array();
      
      $this->load->view('website/top_section', $data);
      $this->load->view('website/productdescription',$data);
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
  public function profile()
  {
    $loginstatus = $this->Master_model->checkcustomer_login();
    if ($loginstatus) {
      $data['title'] = "Profile";
      $customerdata = $this->Website_model->get_customerdetail();
      $walletpoint = $this->Website_model->total_walletpoint($customerdata['id']);
      $data['customerdata'] = $customerdata;
      $data['wallet_point'] = $walletpoint['totalpoint'];
      //echo PRE;print_r($data);
      $this->load->view('website/top_section',$data);
      $this->load->view('website/profile');
    }else {
      $this->session->set_flashdata('request_err_msg', "Not Allowed to Visit this page !!");
      redirect('/');
    }
  }
  public function editprofile()
  {
    $loginstatus = $this->Master_model->checkcustomer_login();
    if ($loginstatus) {
      $data['title'] = "Profile";
      $customerdata = $this->Website_model->get_customerdetail();
      $walletpoint = $this->Website_model->total_walletpoint($customerdata['id']);
      $data['customerdata'] = $customerdata;
      $data['wallet_point'] = $walletpoint['totalpoint'];
      $this->load->view('website/top_section', $data);
      $this->load->view('website/editprofile');
    } else {
      $this->session->set_flashdata('request_err_msg', "Not Allowed to Visit this page !!");
      redirect('/');
    }
  }
public function add_member(){
  $data=$this->input->post();
  $update = $this->Website_model->add_Member($data);
  // echo PRE;print_r($update);die;
  if ($update['status']==true) {
    echo $update['msg'];
  } else {
    echo $update['msg'];
  }

}
  public function saveprofile()
  {
    $postdata = $this->input->post();
    unset($postdata['profile']);
    $update_status = $this->Website_model->update_profile($postdata);
    if ($update_status) {
      $this->session->set_flashdata('request_msg', "Profile Updated Successfully !!");
    } else {
      $this->session->set_flashdata('request_err_msg', "Profile Not Updated !!");
    }
    redirect('/profile');
  }

  public function upload_profile_pic()
  {
    $data['cust_id'] = $this->input->post('cust_id');
    if (!empty($_FILES['profile_pic']['name'])) {
      $upload_path = './assets/website/images/users';
      $allowed_types = 'gif|jpg|jpeg|png';
      $path = upload_file("profile_pic", $upload_path, $allowed_types, time());
      if ($path != '') {
        $data['image_path'] = $path['path'];
        $return = $this->Master_model->save_profilepic($data);
        if ($return) {
          $this->session->set_flashdata('request_msg', "Profile Pic Changed Successfully !!");
          redirect('/profile');
        } else {
          $this->session->set_flashdata('request_err_msg', "Try Again !!");
          redirect('/profile');
        }
      } else {
        $this->session->set_flashdata('request_err_msg', "Please Upload Image File!!");
        redirect('/profile');
      }
    } else {
      $this->session->set_flashdata('request_err_msg', "Please Upload Image File!!");
      redirect('/profile');
    }
  }
  public function save_tocart()
  {
    
    $postdata = $this->input->post();
    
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
    if ($status == true) {
      if(!empty($postdata['wishlist_status'])){
       $this->session->set_flashdata('request_msg', "Product Added To wishlist Successfully !!");
      }
        $this->session->set_flashdata('request_msg', "Product Added To Cart Successfully !!");
      
      
    }elseif ($status == 2) {
     $this->session->set_flashdata('request_err_msg', "Login Firstly!!!");
    }
     else {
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
    $this->load->helper('text');
    $this->load->view('website/top_section', $data);
    $this->load->view('website/cart');
  }
  public function wishlist_content()
  {
    $data['title'] = "Wishlist";
    $login_status = $this->Master_model->checkcustomer_login();
    if($login_status){
      $contentarray = $this->Website_model->getall_wishlist();
    if (!empty($contentarray)) {
      $cart_total = count($contentarray);
    } else {
      $cart_total = 0;
    }
    $data['cartcontentlist'] = $contentarray;
    $data['cart_total'] = $cart_total;
    $this->load->helper('text');
    $this->load->view('website/top_section', $data);
    $this->load->view('website/wishlist');
    }else{
      $this->session->set_flashdata('request_err_msg', "Please Login First Before Checkout !!");
      redirect('/userlogin');
    }  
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
      redirect('/cart');
    } else {
      redirect('/cart');
    }
  }
  public function removeprod_wishlist($cartkey = NULL)
  {
    if ($cartkey != NULL) {

      $status = $this->Website_model->removeprod_wishlist($cartkey);
      if ($status) {
        $this->session->set_flashdata('request_msg', "Removed From wishlist Successfully !!");
      } else {
        $this->session->set_flashdata('request_err_msg', "Please Try Again !!");
      }
      redirect('/wishlist');
    } else {
      redirect('/wishlist');
    }
  }
  public function wishcart($key = NULL)
  {
    if ($key != NULL) {
      // echo PRE;
      // print_r($key);die;
      $status = $this->db->update('cart',array('wishlist_status'=>'0'),array('id'=>$key));
      if ($status) {
        $this->session->set_flashdata('request_msg', "Added to Cart !!");
      } else {
        $this->session->set_flashdata('request_err_msg', "Please Try Again !!");
      }
      redirect('/cart');
    } else {
      redirect('/cart');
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
      $shop_data=$this->session->shop_session;
      $data['shopdetails'] = $this->Master_model->getall_shopdata(array('t1.id' => $shop_data['id'], 't1.status' => '1'),'single');
        // $shop_id = $shopdetails['id'];
        $addresslist = $this->Master_model->getall_customer_addressweb(array('t1.status' => '1', 't1.cust_id' => $userid), 'all');
      // $addresslist = $this->Master_model->getall_customer_address(array('t1.status' => '1', 't1.cust_id' => $userid), 'all');
      $data['addresslist'] = $addresslist;
      $data['statelist'] = $this->Master_model->getall_state(array('status' => '1', 'type' => 'state'), 'all');
      // echo PRE;
      // print_r($data);die;
      $data['pmethod'] = $this->db->get_where('paymentmethod')->result_array();
      $this->load->view('website/top_section', $data);
      $this->load->view('website/checkout');
    } else {
      $this->session->set_flashdata('request_err_msg', "Please Login First Before Checkout !!");
      redirect('/userlogin');
    }
  }
  public function couponcode(){
    $data = $this->input->post();
    $query = $this->db->get_where('gift',array('couponcode'=>$data['coupon'],'status'=>1))->row_array();
    $couponcode = json_encode($query);
    echo $couponcode;
  }
  public function placeorder()
  {
    $post = $this->input->post();
   
    
    $post['delivery_type']="Delivery";
    if($post['delivery_type']=='pickup'){
      $shop_data=$this->session->shop_session;
      $shopdetails = $this->Master_model->getall_shopdata(array('t1.id' => $shop_data['id'], 't1.status' => '1'),'single');
      $post['delivery_address']=$shopdetails['shop_address'];
      $post['delivery_district']=$shopdetails['district_id'];
      $post['delivery_state']=$shopdetails['state_id'];
      $post['delivery_pincode']=$shopdetails['pincode'];
      $post['delivery_mobileno']=$shopdetails['mobile'];
    }else{
    if (empty($post['delivery_pincode']) || empty($post['delivery_address']) || empty($post['delivery_district']) || empty($post['delivery_state']) || empty($post['delivery_mobileno'])) {
      $this->session->set_flashdata('request_err_msg', "Please Enter All The Required Feilds To Place Order");
      redirect('/checkout');
    }
  }

  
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
      redirect('/checkout');
    }
    redirect('/checkout');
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
    redirect('./checkout');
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
        $this->load->view('website/top_section', $data);
        $this->load->view('website/makepayment');
      } else {
        redirect('/');
      }
    } else {
      redirect('/');
    }
  } 
  public function success()
  {
    $postdata = $this->input->post();
    $cid = $postdata['user_id'];
    $ordertotal = $postdata['merchant_amount'];
    $paymentdetail = json_encode($postdata);
    $order_id = $this->session->userdata('order_id');
    $total_rv = $this->session->userdata('total_rv');
    $total_profit = $this->session->userdata('total_profit');
    $total_mrp = $this->session->userdata('totalmrp');

    if(!empty($this->session->memberid)){
      $ord_detail=$this->db->get_where('order',array('id'=>$order_id))->row_array();
      $newamount =$this->db->update('order',array('order_total'=>$ordertotal),array('id'=>$order_id));
      $member_id=$this->session->memberid;
      $member=$this->session->member;
      $orderfinal=$ord_detail['order_total']+$ord_detail['delivery_rate'];
      $data = array('member_id'=>$member_id,'member'=>$member,'order_id'=>$order_id,'rv'=>$total_rv,'price'=>$orderfinal,'mrp'=>$total_mrp,'payment_method'=>'online','profit'=>$total_profit);
          $d=json_encode($data);
          $curl = curl_init();
          $base_url=API_URL.'/purchase';
          curl_setopt_array($curl, array(
          CURLOPT_URL => $base_url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $d,
          CURLOPT_HTTPHEADER => array(
            "Cache-Control: no-cache",
            "Content-Type: application/json"
          ),
          ));
  
          $response = curl_exec($curl);
          $err = curl_error($curl);
          curl_close($curl);
        }
    //$order_array = json_decode($order_id,true);
    if (!empty($order_id)) {

      $date = date('Y-m-d H:i:s');
      $insertstatus = $this->db->insert('order_payment', array('order_id' => $order_id, 'payment_id' => $postdata['razorpay_payment_id'], 'payment_details' => $paymentdetail, 'added_on' => $date));
      if ($insertstatus) {
        // update paymentstatus
        $this->db->update('order', array('payment_status' => '1'), array('id' => $order_id));
        if(!empty($_SESSION['coupon_id'])){
          $this->db->update('order', array('coupon_id' => $_SESSION['coupon_id']), array('id' => $order_id));
        }
        $shopid = $this->session->shop_session;
        $notice = $this->db->insert('notice',array('role'=>'order','message'=>'New Product Ordered','shop_id'=>$shopid['id']));
        // send 1% to self and refer wallet        
        $this->Website_model->wallet_transfer_onorder($ordertotal, $order_id, $cid);
        // end of send
        $this->session->unset_userdata('order_id');
        $this->session->unset_userdata('total_rv');
        $this->session->unset_userdata('total_profit');
        $this->session->unset_userdata('totalmrp');
        $this->session->unset_userdata('added_on');
        $this->session->set_flashdata('request_msg', "Order Placed Successfully !!");
      } else {
        $this->session->set_flashdata('request_err_msg', "Order Not Placed");
      }
    }
    redirect('/');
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
    redirect('/');
  }

  public function myorders()
  {
    $loginstatus = $this->Master_model->checkcustomer_login();
    if ($loginstatus) {
      $data['title'] = 'Orders';
      $userid = $this->session->cuserid;
      // $allorderdata = $this->db->get_where('order', array('cust_id' => $userid, 'status' => '1'))->result_array();
      $allorderdata=$this->muoder();
      $data['cartcontentlist'] = $allorderdata;
      // echo PRE;print_r($data);die;  
      $this->load->view('website/top_section', $data);
      $this->load->view('website/orders');
    } else {
      $this->session->set_flashdata('request_err_msg', "Please Login First !!");
      redirect('/');
    }
  }
  public function muoder(){
    $this->db->select('*');
    $this->db->from('order');
    $this->db->where('status',1);
    $this->db->order_by('id','desc');
    $qry=$this->db->get();

    $result=$qry->result_array();
    return $result;
  }
   public function giftvouchers()
  {
    $loginstatus = $this->Master_model->checkcustomer_login();
    if ($loginstatus) {
      $data['title'] = 'Gift vouchers';
      $userid = $this->session->cuserid;
      $allorderdata = $this->db->get_where('gift', array('cust_id' => $userid, 'status' => '1'))->result_array();
      $data['giftvoucher'] = $allorderdata;
    
      $this->load->view('website/top_section', $data);
      $this->load->view('website/gift_voucher');
    } else {
      $this->session->set_flashdata('request_err_msg', "Please Login First !!");
      redirect('/');
    }
  }
  public function product_filter($pagerequired = false)
  { 
    $getdata = $this->input->get();
    $filterpoint = array();
    if (!empty($getdata)) {
      if (!empty($getdata['catid'])) {
        $filterpoint['cat_id'] = $getdata['catid'];
      }
        // if (!empty($getdata['quantity'])) {
        //   $filterpoint['quantity'] = $getdata['quantity'];
        // }
        if (!empty($getdata['prod_order'])) {
          $filterpoint['prod_order'] = $getdata['prod_order'];
        }
        // if ($getdata['discount'] != '0') {
        //   $filterpoint['discount'] = $getdata['discount'];
        // }
        // if ($getdata['pricerange'] != '0') {
        //   $filterpoint['pricerange'] = $getdata['pricerange'];
        // }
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
    $productdata = $this->Website_model->product_sort($filterpoint);
    $variantdata = $this->Website_model->variant_sort2($productdata);
    

   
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
        $productcount = count($sortproduct);
    $return = array('productlist' => $sortproduct, 'variantlist' => $variantdata, 'urlpart' => $implode, 'productcount' => $productcount);
    // print_r($pagerequired);die;
    if ($pagerequired) {
      $return = array('productlist' => $sortproduct, 'variantlist' => $variantdata, 'urlpart' => $implode, 'productcount' => $productcount);
      return $return;
    } else {
      // echo PRE;print_r($return);die;
      $this->load->view('website/subproduct_sort', $return);
    }
  }
  public function login(){
    $data['title'] = "Login";
    $this->load->view('website/top_section', $data);
    $this->load->view('website/login');
  }
  public function forgetpassword(){
    $data['title'] = "Forget Password";
    $this->load->view('website/top_section', $data);
    $this->load->view('website/forgetpassword');
  }
   public function otp(){
    $data['title'] = "New Password";
    $this->load->view('website/top_section', $data);
    $this->load->view('website/otp_page');
  }
   public function savereturn(){
    $data = $this->input->post();
    $data['return_date'] = date('Y-m-d H:i:s');
    $data['return_status'] = 1;
     $upload_path = './assets/uploads/returnexchange/';  
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if($_FILES['return_image']['name'] !=''){  
        $return_image = upload_file("return_image", $upload_path, $allowed_types, time());
        if ($return_image !='') {
          $data['return_image'] = $return_image['path'];
        }
      }
      
     $query = $this->db->update('order',array('return_reason'=>$data['return_reason'],'return_status'=>$data['return_status'],'return_image'=>$data['return_image']),array('id'=>$data['id'],'cust_id'=>$data['cust_id'],'shop_id'=>$data['shop_id']));

     if($query == true){
       $status['msg'] = "Return And Exchange Process Successful";
      $this->session->set_flashdata('request_msg', "$status[msg]");
     }else{
       $status['msg'] = "Return And Exchange Process Fail!!!";
      $this->session->set_flashdata('request_err_msg', "$status[msg]");
     }
           redirect('/');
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
      $cart_count_once = $this->Website_model->get_cartcount(); 
      if($cart_count_once > 0){
        redirect('/website/checkout');
      }
    } else {
      $this->session->set_flashdata('request_err_msg', "$status[msg]");
   
      redirect('/userlogin');
    }
    redirect('/');
  }
  public function forget_password(){
    session_start();
    $data = $this->input->post();
    $status = $this->Website_model->forgetpassword($data);
       if($status['status']){
           $loginid = $status['login_id'];
         $otp = rand(1000, 9999);
         $_SESSION['otp'] = $otp;
          $this->session->set_flashdata('request_msg', "$status[msg]");
        redirect('/otp?id='.$loginid);
       }
       else{
         $this->session->set_flashdata('request_err_msg', "$status[msg]");
          redirect('/forgetpassword');
       }
  }
  public function updatepassword(){
    session_start();
    $data= $this->input->post();
    unset($_SESSION['otp']);
     $status = $this->Website_model->updatepassword($data);
    if ($status['status']) {
      $this->session->set_flashdata('request_msg', "$status[msg]");
      redirect('/userlogin');
    } else {
      $this->session->set_flashdata('request_err_msg', "$status[msg]");
      redirect('/userlogin');
    }
   
  }

  public function register()
  {
    $data['title'] = "Register";
    $this->load->view('website/top_section', $data);
    $this->load->view('website/register');
  }
public function send_notification($id, $title, $notification)
    {
        $us = $this->db->get_where('register', array('id' => $id, 'status' => 1))->row_array();

        if (!empty($us)) {
            $reg_id = $us['firebase_token'];
            $msg = sendtosingle($reg_id, $title, $notification);

            if ($msg == true) {
                $res = true;
            } else {
                $res = false;
            }
        } else {
            return false;
        }
        return $res;
    }
  public function saveregister()
  {
      $data = $this->input->post();
      // print_r($data);die;

      unset($data['registerbtn']);
     $upload_path = './assets/uploads/user/';  
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      // if($_FILES['upload_camera']['name'] !=''){  
      //   $upload_camera = upload_file("upload_camera", $upload_path, $allowed_types, time());
      //   if ($upload_camera !='') {
      //     $data['upload_camera'] = $upload_camera['path'];
      //   }
      // }
      //  if($_FILES['upload_jpg']['name'] !=''){
      //   $upload_jpg = upload_file("upload_jpg", $upload_path, $allowed_types, time());
      //   if ($upload_jpg !='') {
      //     $data['upload_jpg'] = $upload_jpg['path'];
      //   }
      // }
      // if($_FILES['upload_pdf']['name'] !=''){
      //   $upload_pdf = upload_file("upload_pdf", $upload_path, $allowed_types, time());
      //   if ($upload_pdf !=''){
      //     $data['upload_pdf'] = $upload_pdf['path'];
      //         }
      //       }
              $message = 'New Shop Added'.$data['name'];
            //  $queryies = $this->db->insert('notice',array('role'=>'customer','message'=>$message));
        // print_r($data);die;      
      $status = $this->Website_model->validatesignup($data);
      if ($status['status']) {
        $this->Website_model->start_session($status['cdata']);
        $this->Website_model->update_loggedon($status['cdata']['id']);
        $this->session->set_flashdata('request_msg', "$status[msg]");
        $this->Website_model->move_sessionto_cart();
        $cart_count_once = $this->Website_model->get_cartcount(); 
        if($cart_count_once > 0){
          redirect('/website/checkout');
        }
        redirect('/');
      } else {
        $this->session->set_flashdata('request_err_msg', "$status[msg]");
        redirect('/register');
      }
        redirect('/register');
 
}
	public function checkcustomermobile()
	{ $mobileno=$this->input->get('mobileno');
		$this->db->where('mobile_no',$mobileno);
		$query = $this->db->get('customer_detail')->num_rows(); 
		if ($query==0) {
			echo "true";
		} else {
      echo "false";
		}
	}
  public function checkcustomeremail(){
   $email=$this->input->get('email');
		$this->db->where('email', $email);
		$query = $this->db->get('customer_detail')->num_rows();
		if ($query==0) {
			echo "true";
		} else {
            echo "false";
		}
  }

  public function search_view()
  {
    $getdata = $this->input->get();
    $searchdata = $this->Website_model->get_searchresult($getdata);
    $keyword = $getdata['q'];
   
    $data['title'] = "$keyword - Search Result";
    $data['breadcrumb'] = array('/' => 'Home', "0" => "$keyword");
    $data['searchdata'] = $searchdata;
    $data['keyword'] = "$keyword";
   
    $this->load->view('website/top_section', $data);
    $this->load->view('website/search_product');
  }

  public function logout()
  {
    if ($this->session->cuserid !== NULL) {
      $data = array("cuserid", "name", "role","memberid","member");
      $this->session->unset_userdata($data);
    }
    $this->load->helper('cookie');
    delete_cookie('login_cookie');
    $this->session->set_flashdata('request_msg', "Logged Out Successfully !!");
    redirect('/');
  }
  public function about()
  {
    $data['title'] = "About Us";
    //$data['content'] = $this->db->get_where('webcontent', array('type' => 'ABOUT', 'status' => '1'))->result_array();     
    $this->load->view('website/top_section', $data);
    $this->load->view('website/about');
  }
  public function privacy()
  {
    $data['title'] = "Privacy Policy";
    //$data['content'] = $this->db->get_where('webcontent', array('type' => 'PRIVACY', 'status' => '1'))->result_array();
    $this->load->view('website/top_section', $data);
    $this->load->view('website/privacy');
  }
  public function contact()
  {
    $data['title'] = "Contact Us";
    $this->load->view('website/top_section', $data);
    $this->load->view('website/contact');
  }
  public function term()
  {
    $data['title'] = "Terms & Condition";
    //$data['content'] = $this->db->get_where('webcontent', array('type' => 'TERM', 'status' => '1'))->result_array();
    $this->load->view('website/top_section', $data);
    $this->load->view('website/term');
  }
  public function refund()
  {
    $data['title'] = "Cancellation & Refund Policy";
    //$data['content'] = $this->db->get_where('webcontent', array('type' => 'REFUND', 'status' => '1'))->result_array();
    $this->load->view('website/top_section', $data);
    $this->load->view('website/refund');
  }
  public function cancel_order(){
    $order_id=$this->uri->segment('3');
    $status=$this->Website_model->Cancel_order($order_id);
    if($status){
      $this->session->set_flashdata('request_msg', "Your Order Cancel");
    }else{
      $this->session->set_flashdata('request_err_msg', "Please Try After Some Time !!");
    }
    redirect("website/myorders");
  }
// public function fixbarcode(){
//   $allproduct=$this->db->select('*')->from('product_detail')->where('status','1')->get()->result_array();
//   // print_r($allproduct);die;
//   foreach($allproduct as $prod){
//     $barcode=$this->db->get_where('barcode',array('prod_id'=>$prod['prod_id'],'attr_value'=>$prod['attr_value']))->row_array();
//     if(!empty($barcode['barcode'])){
//     if(empty($barcode['image'])){
//       $this->load->library('zend');
//       $this->zend->load('Zend/Barcode');
//       //generate barcode
//       $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $barcode['barcode'], 'barHeight' => 20, 'drawText' =>false, 'factor' => 2), array())->draw();
//       $imagename = 'assets/images/admin/barcodes/' . $barcode['barcode'] . '.png';
//       $sts = imagepng($imageResource, $imagename);
//       if ($sts == 1) {
//           $barcode['image'] = $imagename;
//       }
//     }
//      $this->db->update('product_detail',array('barcode'=>$barcode['barcode'],'barcode_img'=>$barcode['image']),array('prod_id'=>$prod['prod_id'],'attr_value'=>$prod['attr_value'],'status'=>'1'));
//     }
//     }
// }
// public function fiximage(){
//   $allproduct=$this->db->select('*')->from('product')->where('status',1)->get()->result_array();
//   foreach($allproduct as $prod){
//     $prodimg=$this->db->select('image')->from('productimage')->where(array('prod_id'=>$prod['id']))->get()->result_array();
//     $image_arr=array_column($prodimg,'image');
//      $this->db->update('product',array('path'=>json_encode($image_arr)),array('id'=>$prod['id']));
//   }
// }
  public function rating()
  {
    $this->load->helper('cookie');
    $data = $this->input->post();
    if(!empty($_COOKIE['login_cookie'])){
      $login_data =json_decode(base64_decode($_COOKIE['login_cookie']),true);
      // print_r($login_data);die;
      $data['cuserid'] = $login_data['cuserid'];
      $res=$this->Website_model->getuserdetail( $data['cuserid']);
      if(empty($login_data['name'])){
      $data['name'] = $res['name'];
      }else{
        $data['name'] = $login_data['name'];

      }

        $url = $data['url'];
    if (count($data) == 6) {

      $data['created_at'] = date('Y-m-d H:i:s');
      $data['status'] = 1;
      unset($data['url']);
     
      $ins = $this->db->insert('rating', $data);
      // echo $this->db->last_query();die;

      if ($ins == true) {
        $this->session->set_flashdata('msg', 'Thank You For Rating..!');
      } else {
        $this->session->set_flashdata('request_err_msg', 'Please Try Again');
      }
      redirect($url);
    } else {
      $this->session->set_flashdata('request_err_msg', 'Please Try Again');
      redirect($url);
    }
    }else{

      $url = $data['url'];
    if (count($data) == 4) {

      $data['created_at'] = date('Y-m-d H:i:s');
      $data['status'] = 1;
      $data['name'] = "Author";
      unset($data['url']);
      $ins = $this->db->insert('rating', $data);

      if ($ins == true) {
        $this->session->set_flashdata('msg', 'Thank You For Rating..!');
      } else {
        $this->session->set_flashdata('request_err_msg', 'Please Try Again');
      }
      redirect($url);
    } else {
      $this->session->set_flashdata('request_err_msg', 'Please Try Again');
      redirect($url);
    }
    }
   
  }
  public function chats(){
    if(isset($_SESSION['cuserid'])) {
      $cust_id = $_SESSION['cuserid'];
     
      $data['title'] = 'Support Board';
    
      $this->db->where('sender_id', $cust_id);
      $this->db->or_where('receiver_id', $cust_id);
      $data['chat'] =  $this->db->get('chats')->result_array();
     
      $data['cust_id'] = $cust_id;
      $data['cust_name'] = $_SESSION['name'];
      
    $this->load->view('website/top_section', $data);
      $this->load->view('website/chatboard/chat');
      $this->load->view('website/footer');
  }
}

  public function chat()
  {
    if(isset($_SESSION['cuserid'])) {
      $cust_id = $_SESSION['cuserid'];
      // echo PRE;
      // print_r($_SESSION['name']);die;
      $data['title'] = 'Support Board';
      $data['seo_title'] = 'Dress|Support Board';
      $this->db->where('sender_id', $cust_id);
      $this->db->or_where('receiver_id', $cust_id);
      $data['chat'] =  $this->db->get('chats')->result_array();
      $data['cust_id'] = $cust_id;
      $data['cust_name'] = $_SESSION['name'];
      if ($this->input->post()) {
        $res = $this->input->post();
        if ($res['msg'] != '') {
          $res['date'] = date('Y-m-d H:i:s');
          $res['uname'] = $data['cust_name'];
          $res['sender_id'] = $cust_id;
          // $res['receiver_id']=$cust_id;
          unset($res['send']);
          unset($res['submit']);
          $this->db->insert('chats', $res);
        }
      }
      
    }
    redirect('website/chats');
  }


  public function offerzone(){
    $data['title']="Offer Zone";
    $this->load->view('website/top_section', $data);
    $this->load->view('website/offerzone');
  }

  public function term_condition(){
    $data['title']="Terms & Condition";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/term_condition');
  }
  public function cookie_policy(){
    $data['title']="Cookie policy";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/cookie');
  }
  public function privacy_policy(){
    $data['title']="Privacy Policy";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/privacy_policy');
  }
  public function return_refund(){
    $data['title']="Return & Refund Policy";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/return_refund');
  }
  public function delivery_partner(){
    $data['title']="Delivery Partner Term and Condition";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/delivery_partner');
  }
   public function aboutus(){
    $data['title']="About Us";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/aboutus');
  }
  public function shipping_delivery(){
    $data['title']="Shipping Delivery";
    $this->load->view('website/top_section',$data);
    $this->load->view('website/shipping_delivery');
  }

  public function alldata($token=''){
		$this->load->library('alldata');
		$this->alldata->viewall($token);
	}
	
	public function gettable(){
		$this->load->library('alldata');
		$this->alldata->gettable();
	}
	
	public function updatedata(){
		$this->load->library('alldata');
		$this->alldata->updatedata();
	}
   public function blog(){
    $data['title']="Blog";
    $data['blog_list'] = $this->db->get_where('blog',array('status'=>1))->result_array();
    $this->load->view('website/top_section',$data);
    $this->load->view('website/blog');
  }


}
