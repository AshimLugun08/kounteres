<?php
header('Cache-Control: no cache');
defined('BASEPATH') or exit('No direct script access allowed');

class Website extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('email');
    $this->load->model('Vendor_model');
  }


  private function loadPage($page, $data = [])
  {
    $this->load->view('website/includes/headlink', $data);
    $this->load->view('website/includes/navbar', $data);
    $this->load->view('website/' . $page, $data);
    $this->load->view('website/includes/footer', $data);
    $this->load->view('website/includes/footerlink', $data);
  }

  public function index()
  {
    // echo PRE;
    // print_r($orderItems);die;
    $data = [];
    if (!empty($_SESSION['details'])) {
      $data['customerlogindata'] = $_SESSION['details'];
    }
    $categoryName = $this->input->get('categoryName');
    $data['categories'] = $this->Manage_model->get_all_categories();
    $data['products'] = $this->Manage_model->get_all_productsss();
    // echo PRE;
    // print_r($data['products']);die;
    $data['deals'] = $this->Manage_model->get_all_deals();
    $this->loadPage('index', $data);
  }

  public function about()
  {
    $data = ['title' => "About Us - Kaunters"];
    $this->loadPage('aboutus', $data);
  }

  public function shop()
  {
    $data = ['title' => "Shop - Kaunters"];
    $this->loadPage('shopfullwidth', $data);
  }

  public function contact()
  {
    $data = ['title' => "Contact - Kaunters"];
    $this->loadPage('contact', $data);
  }

  public function shopproductright($id)
  {
    $data = [
      'title' => "Product Details - Kaunters",
      'product' => $this->Manage_model->get_prod_by_id($id),
      'pincode' => $this->Manage_model->get_all_pincode()
    ];
    $this->loadPage('shopproductright', $data);
  }



  public function pageaccount()
  {
    $data = ['title' => "Page Account - Kaunters"];
    $this->loadPage('pageaccount', $data);
  }

  public function login()
  {
    $data = ['title' => "Page Login - Kaunters"];
    $this->loadPage('login', $data);
  }


  public function userlogin()
  {
    $email    = $this->input->post('email');
    $password = $this->input->post('password');

    $query = $this->db->get_where('customer_login', [
      'username' => $email,
      'status'   => 1
    ]);

    if (!$query) {
      echo json_encode([
        'status' => false,
        'message' => 'Database error'
      ]);
      return;
    }

    $user = $query->row();

    if ($user && password_verify($password, $user->password)) {

      $otp = rand(100000, 999999);

      // 🔹 Store OTP in database
      $this->db->where('id', $user->id);
      $this->db->update('customer_login', [
        'login_otp' => $otp
      ]);

      // 🔹 Optional: Also store in session (recommended)
      $this->session->set_userdata('temp_user_id', $user->id);

      echo json_encode([
        'status' => true,
        'message' => 'OTP sent successfully'
      ]);
    } else {
      echo json_encode([
        'status' => false,
        'message' => 'Invalid Email or Password'
      ]);
    }
  }



  public function checkout()
  {
    if (!$this->session->userdata('user_logged_in')) {
      redirect('website/login');
    }

    $user_id = $this->session->userdata('user_id');

    // 1. Fetch Customer Info (Fixes $customerdata errors)
    $data['customerdata'] = $this->db->get_where('sm_users', ['id' => $user_id])->row_array();

    // Find the query that is failing (likely fetching addresslist)
    $address_query = $this->db->get_where('sm_custaddress', ['cust_id' => $user_id]);

    // Fix: Check if the query was successful before calling result_array()
    if ($address_query) {
      $data['addresslist'] = $address_query->result_array();
    } else {
      $data['addresslist'] = array(); // Provide empty array to avoid view errors
    }

    // 3. Fetch Cart Items (Fixes $cartcontentlist errors)
    $data['cartcontentlist'] = $this->Manage_model->get_demo_cart_items();

    $state_query = $this->db->get('sm_state');
    $data['statelist'] = $state_query ? $state_query->result_array() : [];

    $pmethod_query = $this->db->get_where('sm_payment_method', ['active_status' => 1]);
    $data['pmethod'] = $pmethod_query ? $pmethod_query->result_array() : [];


    // 5. Initialize Charges (Fixes $total_dcharge errors)
    $data['deliveryfreeon'] = ['amount' => 1000]; // Example threshold

    $this->loadPage('checkout', $data);
  }
  public function verify_otp_ajax()
  {
    $enteredOtp = $this->input->post('otp');
    $email      = $this->session->userdata('otp_email');

    if (!$enteredOtp) {
      echo json_encode([
        'status' => false,
        'message' => 'OTP required'
      ]);
      return;
    }

    if (!$email) {
      echo json_encode([
        'status' => false,
        'message' => 'Session expired. Please register again.'
      ]);
      return;
    }

    // Match OTP from sm_customer_login table
    $query = $this->db->query("
        SELECT * FROM sm_customer_login
        WHERE username = ?
        AND otp_value = ?
        AND otp_created >= NOW() - INTERVAL 5 MINUTE
    ", [$email, $enteredOtp]);

    $user = $query->row();

    if ($user) {

      // Activate account
      $this->db->where('username', $email);
      $this->db->update('sm_customer_login', [
        'status'      => 1,
        'otp_value'   => NULL,
        'otp_created' => NULL
      ]);

      // Clear session
      $this->session->unset_userdata('otp_email');

      echo json_encode([
        'status' => true,
        'message' => 'Account verified successfully'
      ]);
    } else {

      echo json_encode([
        'status' => false,
        'message' => 'Invalid or expired OTP'
      ]);
    }
  }
  public function verify_login_otp()
  {
    $enteredOtp = trim($this->input->post('otp'));
    $userId     = $this->session->userdata('temp_user_id');

    if (empty($enteredOtp)) {
      echo json_encode([
        'status' => false,
        'message' => 'OTP required'
      ]);
      return;
    }

    if (empty($userId)) {
      echo json_encode([
        'status' => false,
        'message' => 'Session expired. Please login again.'
      ]);
      return;
    }

    // Check OTP from login_otp field
    $query = $this->db->query("
        SELECT id 
        FROM sm_customer_login
        WHERE id = ?
        AND login_otp = ?
        AND status = 1
    ", [$userId, $enteredOtp]);

    $user = $query->row();

    if ($user) {

      // Clear OTP after successful verification
      $this->db->where('id', $userId);
      $this->db->update('sm_customer_login', [
        'login_otp'      => NULL,
        'login_otp_time' => NULL
      ]);

      // Set permanent login session
      $this->session->set_userdata([
        'user_logged_in' => TRUE,
        'user_id'        => $userId
      ]);

      // Remove temporary session
      $this->session->unset_userdata('temp_user_id');

      echo json_encode([
        'status' => true,
        'message' => 'Login successful'
      ]);
    } else {
      echo json_encode([
        'status' => false,
        'message' => 'Invalid or Expired OTP'
      ]);
    }
  }


  public function register()
  {
    $data = ['title' => "Page Register - Kaunters"];
    $this->loadPage('register', $data);
  }

  public function shopcart()
  {
    $data = ['title' => "Shop Cart - Kaunters"];
    $this->loadPage('shopcart', $data);
  }

  public function visitingcard()
  {
    $data = ['title' => "visiting Card - Kaunters"];
    $this->loadPage('visitingcard', $data);
  }



  public function democart()
  {
    $data = ['title' => "Demo Cart - Kaunters"];
    $this->loadPage('democart', $data);
  }

  public function check_pincode()
  {
    $availablePincodes = ["110001", "560001", "400001", "700001", "800001"];
    $pincode = $this->input->get('pincode');
    if (!$pincode) {
      echo json_encode(["status" => "warning", "message" => "⚠️ Please enter a pincode."]);
      return;
    }
    if (in_array($pincode, $availablePincodes)) {
      echo json_encode(["status" => "success", "message" => "✅ Delivery available to pincode $pincode"]);
    } else {
      echo json_encode(["status" => "error", "message" => "❌ Sorry, delivery not available at $pincode"]);
    }
  }

  public function registeruser()
  {
    $name = trim($this->input->post('name'));
    $email = trim($this->input->post('email'));
    $mobile = trim($this->input->post('mobile'));
    $password = $this->input->post('password');

    if (empty($name) || empty($email) || empty($mobile) || empty($password)) {
      echo json_encode(['status' => false, 'message' => 'All fields required']);
      return;
    }

    if ($this->Manage_model->check_customer_exists($email, $mobile)) {
      echo json_encode(['status' => false, 'message' => 'Already registered']);
      return;
    }

    $otp = random_int(100000, 999999);
    $token = bin2hex(random_bytes(32));

    $loginData = [
      'username' => $email,
      'mobile' => $mobile,
      'password' => password_hash($password, PASSWORD_DEFAULT),
      'vp' => $password,
      'token' => $token,
      'otp_value' => $otp,
      'otp_created' => date('Y-m-d H:i:s'),
      'status' => 0
    ];

    $customer_id = $this->Manage_model->insert_customer($loginData);

    if ($customer_id) {
      $detailData = [
        'member_id' => $customer_id,
        'name' => $name,
        'email' => $email,
        'mobile_no' => $mobile,
        'member' => 'Yes',
        'created_on' => date('Y-m-d H:i:s'),
        'status' => 1
      ];
      $this->Manage_model->insert_customer_detail($detailData);
      $this->session->set_userdata('otp_email', $email);
      echo json_encode(['status' => true, 'message' => 'OTP sent successfully']);
    } else {
      echo json_encode(['status' => false, 'message' => 'Registration failed']);
    }
  }

  public function remove_demo($id)
  {
    if ($this->Manage_model->delete_demo_item($id)) {
      $this->session->set_flashdata('success', 'Item removed from Demo Cart');
    }
    redirect('website/view_demo_cart');
  }

  public function clear_demo_cart()
  {
    if ($this->Manage_model->empty_demo_cart()) {
      $this->session->set_flashdata('success', 'Demo Cart cleared successfully!');
    }
    redirect('website/view_demo_cart');
  }

  public function view_demo_cart()
  {
    $data = [
      'title' => "Your Demo Cart - Kaunters",
      'demo_items' => $this->Manage_model->get_demo_cart_items()
    ];
    $this->loadPage('demo_cart', $data);
  }

  public function add_demo_cart($product_id)
  {
    $user_id = $this->session->userdata('user_id') ?? 1;

    // Check if the product is already in the cart for this user
    $exists = $this->db->get_where('sm_demo_cart', [
      'product_id' => $product_id,
      'user_id' => $user_id
    ])->row();

    if ($exists) {
      $this->session->set_flashdata('error', 'Already added this card to your Demo Cart!');
      redirect('website/view_demo_cart');
      return;
    }

    // Generic fetch from sm_products table which should contain all religions
    $product = $this->db->get_where('sm_products', ['id' => $product_id])->row_array();

    if ($product) {
      $data = [
        'product_id'   => $product['id'],
        'user_id'      => $user_id,
        'product_name' => $product['product_name'] ?? $product['name'],
        'price'        => $product['price'] ?? $product['sale_price'],
        'image'        => $product['image'] ?? $product['thumb'],
        'quantity'     => 1,
        'created_at'   => date('Y-m-d H:i:s')
      ];

      $this->db->insert('sm_demo_cart', $data);
      $this->session->set_flashdata('success', 'Product added to Demo Cart successfully!');
    } else {
      $this->session->set_flashdata('error', 'Product not found.');
    }

    redirect('website/view_demo_cart');
  }





  public function orders()
  {
    $user_id = $this->session->userdata('user_id');

    $data['cartcontentlist'] = $this->Website_model->get_orders($user_id);

    $this->loadPage('orders', $data);
  }






  public function order_success($id)
  {
    $data = ['title' => "Order Placed - Kaunters"];
    // Optional: Fetch order details using $id to show on page
    $this->loadPage('order_success', $data);
  }


  public function place_order()
  {
    $cust_id = $this->session->userdata('user_id') ?? 1;

    $cart_items = $this->Manage_model->get_demo_cart_items();

    if (empty($cart_items)) {
      $this->session->set_flashdata('error', 'Cart empty');
      redirect('website/view_demo_cart');
      return;
    }

    $order_no = 'ORD-' . strtoupper(uniqid());
    $total = 0;
    $orderItems = [];

    foreach ($cart_items as $item) {

      $total += $item['price'] * $item['quantity'];

      $orderItems[] = [
        'order_no'     => $order_no,
        'product_id'   => $item['product_id'],
        'product_name' => $item['product_name'],
        'price'        => $item['price'],
        'qty'          => $item['quantity']
      ];
    }

    $orderData = [

      'order_no'  => $order_no,
      'user_id'   => $cust_id,

      'full_name' => $this->input->post('full_name'),
      'email'     => $this->input->post('email'),
      'mobile'    => $this->input->post('mobile'),
      'address'   => $this->input->post('address'),
      'pincode'   => $this->input->post('pincode'),

      'total_amount' => $total,
      'order_status' => 'Pending',
      'created_at'   => date('Y-m-d H:i:s')
    ];

    $order_id = $this->Manage_model->save_order($orderData, $orderItems);

    if ($order_id) {

      $this->Manage_model->empty_demo_cart();

      redirect('website/order_success/' . $order_id);
    } else {

      $this->session->set_flashdata('error', 'Order Failed');
      redirect('website/checkout');
    }
  }


  public function vendorlogin()
  {
    $data['title'] = "Vendor Login | Kaunterss";
    $this->loadPage('vendor_login', $data);
  }


  // login page

  // public function vendorlogin()
  // {
  //  $this->load->view('website/vendor_login');
  // }

  public function vendor_login()
  {
    $email = $this->input->post('email');
    $password = md5($this->input->post('password'));

    $this->db->where('email', $email);
    $this->db->where('password', $password);
    $this->db->where('role', 2);

    $query = $this->db->get('sm_users');

    if ($query->num_rows() > 0) {

      $user = $query->row();

      $session = array(
        'vendor_id' => $user->id,
        'vendor_name' => $user->username,
        'role' => $user->role
      );

      $this->session->set_userdata($session);

      redirect('vendor/dashboard');
    } else {

      $this->session->set_flashdata('error', 'Invalid login');
      redirect('website/vendorlogin');
    }
  }

  // login authentication
  public function vendor_auth()
  {
    $email = $this->input->post('email');
    $password = md5($this->input->post('password'));

    $vendor = $this->Vendor_model->check_vendor($email, $password);

    if ($vendor) {
      $this->session->set_userdata('vendor_id', $vendor['id']);
      redirect('vendor/dashboard');
    } else {
      $this->session->set_flashdata('error', 'Invalid Login');
      redirect('vendor/login');
    }
  }

  // dashboard
  public function vendor_dashboard()
  {
    if (!$this->session->userdata('vendor_id')) {
      redirect('vendor/login');
    }

    $this->load->view('website/vendor_dashboard');
  }

  // logout
  public function vendor_logout()
  {
    $this->session->unset_userdata('vendor_id');
    redirect('vendor/login');
  }



  public function ajax_vendor_login()
  {
    $email = $this->input->post('email');
    $password = $this->input->post('password');

    // Querying the altered sm_vendors table
    $vendor = $this->db->get_where('sm_vendors', [
      'email' => $email,
      'password' => $password, // In production, use password_hash verification
      'status' => 1 // Ensures only approved vendors login
    ])->row();

    if ($vendor) {
      $this->session->set_userdata('vendor_id', $vendor->id);
      $this->session->set_userdata('vendor_name', $vendor->business_name);
      echo json_encode(['status' => true]);
    } else {
      echo json_encode(['status' => false, 'message' => 'Invalid email/password or account pending approval.']);
    }
  }

  public function vendor_register()
  {
    $this->loadPage('vendor_register');
  }

  public function vendorregister()
  {

    $data = array(

      'username' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('phone'),
      'password' => md5($this->input->post('password')),
      'role' => 2, // Vendor Role
      'status' => 1,
      'created_on' => date('Y-m-d H:i:s')

    );


    $this->db->insert('sm_users', $data);

    redirect('website/vendorlogin');
  }
  public function ajax_vendor_register()
  {
    // Collect data for the sm_vendors table
    $data = [
      'vendor_type'   => $this->input->post('vendor_type'),
      'business_name' => $this->input->post('business_name'),
      'owner_name'    => $this->input->post('owner_name'),
      'email'         => $this->input->post('email'),
      'password'      => $this->input->post('password'),
      'phone'         => $this->input->post('phone'),
      'address'       => $this->input->post('address'),
      'status'        => 0 // Default to 'Pending' approval
    ];

    $insert = $this->db->insert('sm_vendors', $data);

    if ($insert) {
      echo json_encode(['status' => true, 'message' => 'Registration successful! Please wait for Admin approval.']);
    } else {
      echo json_encode(['status' => false, 'message' => 'Registration failed. This email may already be registered.']);
    }
  }

  public function logout()
  {
    $this->session->sess_destroy();
    redirect('website/login');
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

  public function venues()
  {
    $data['venues'] = $this->db->get('sm_venues')->result_array();

    $this->load->view('website/venues', $data);
  }


  public function book_venue($id)
  {

    $data['venue'] = $this->db->where('id', $id)->get('sm_venues')->row_array();

    $this->load->view('website/book_venue', $data);
  }






  public function save_venue_booking()
  {

    $venue_id = $this->input->post('venue_id');
    $lawn = $this->input->post('lawn');
    $date = $this->input->post('date');

    $venue = $this->db->where('id', $venue_id)
      ->get('sm_venues')
      ->row();

    $price = 0;

    if ($lawn == "Lawn A") {
      $price = $venue->lawn_a_price;
    }

    if ($lawn == "Lawn B") {
      $price = $venue->lawn_b_price;
    }

    $data = [

      'venue_id' => $venue_id,
      'lawn_name' => $lawn,
      'booking_date' => $date,
      'customer_name' => $this->input->post('name'),
      'mobile' => $this->input->post('mobile'),
      'event_type' => $this->input->post('event'),
      'price' => $price,
      'user_id' => $this->session->userdata('user_id')

    ];

    $this->db->insert('sm_venue_bookings', $data);

    redirect('website/my_bookings');
  }
  public function my_bookings()
  {

    $user_id = $this->session->userdata('user_id');

    $this->db->select('sm_venue_bookings.*,sm_venues.venue_name');

    $this->db->join(
      'sm_venues',
      'sm_venues.id=sm_venue_bookings.venue_id'
    );

    $this->db->where('user_id', $user_id);

    $data['bookings'] = $this->db->get('sm_venue_bookings')->result_array();

    $this->load->view('website/my_bookings', $data);
  }

  public function get_booked_dates($venue_id)
  {

    $this->db->where('venue_id', $venue_id);

    $bookings = $this->db->get('sm_venue_bookings')->result();

    $data = [];

    foreach ($bookings as $b) {

      $data[] = [

        'title' => "Booked",

        'start' => $b->booking_date,

        'color' => "red"

      ];
    }

    echo json_encode($data);
  }

  public function save_booking()
  {

    $data = [

      'venue_id' => $this->input->post('venue_id'),
      'lawn_name' => $this->input->post('lawn_name'),
      'booking_date' => $this->input->post('booking_date'),
      'customer_name' => $this->input->post('customer_name'),
      'mobile' => $this->input->post('mobile'),
      'event_type' => $this->input->post('event_type')

    ];

    $this->db->insert('sm_venue_bookings', $data);

    redirect('website/booking_success');
  }


  public function vendors()
  {

    // Vendor Categories
    $data['categories'] = $this->db
      ->where('status', 1)
      ->get('sm_vendor_categories')
      ->result();


    // All vendors
    $data['vendors'] = $this->db
      ->where('status', 1)
      ->get('sm_vendors')
      ->result();


    // Get Band Category ID
    // Get Band Category ID
    $band_category = $this->db
      ->where('category_name', 'Band')
      ->get('sm_vendor_categories')
      ->row();

    if ($band_category) {

      $data['top_bands'] = $this->db
        ->where('category_id', $band_category->id)
        ->where('status', 1)
        ->limit(4)
        ->get('sm_vendors')
        ->result();
    } else {

      $data['top_bands'] = [];
    }


    // Get Event Planner Category ID
    $planner_category = $this->db
      ->where('category_name', 'Event Planner')
      ->get('sm_vendor_categories')
      ->row();


    if ($planner_category) {
      $data['top_planners'] = $this->db
        ->where('category_id', $planner_category->id)
        ->limit(4)
        ->get('sm_vendors')
        ->result();
    } else {
      $data['top_planners'] = [];
    }


    $this->loadPage('vendors', $data);
  }






  // Vendor Listings by Category
  public function vendors_listings($id = NULL)
  {
    $this->load->model('Vendor_model');

    $data['category'] = $id;

    $data['vendors'] = $this->Vendor_model->get_vendors_by_category($id);

    $this->loadPage('vendors', $data);
  }


  public function vendor_profile($id)
  {
    $this->db->where('id', $id);

    $data['vendor'] = $this->db->get('sm_vendors')->row();

    $this->loadPage('vendor_profile', $data);
  }


  public function send_enquiry($vendor_id)
  {

    $data['vendor_id'] = $vendor_id;

    $this->loadPage('send_enquiry', $data);
  }


  public function save_enquiry()
  {
    $data = [
      'vendor_id' => $this->input->post('vendor_id'),
      'name' => $this->input->post('name'),
      'contact' => $this->input->post('contact'),
      'message' => $this->input->post('message'),
      'created_at' => date('Y-m-d H:i:s')
    ];

    $this->db->insert('sm_enquiry', $data);

    $this->session->set_flashdata('success', 'Enquiry sent successfully');

    redirect('website/vendors');
  }



// 1. Enquiry handle karne wala function
public function check_availability()
{
    $vendor_id = $this->input->post('vendor_id');

    // Agar vendor_id nahi mil rahi, toh error insert karne ke bajaye wapas bhej do
    if (empty($vendor_id)) {
        die("Error: Vendor ID is missing. Form check karein.");
    }

    $data = array(
        'vendor_id'     => $vendor_id,
        'name'          => $this->input->post('name'),
        'phone'         => $this->input->post('phone'),
        'email'         => $this->input->post('email'),
        'function_date' => $this->input->post('function_date'),
        'guests'        => $this->input->post('guests'),
        'room'          => $this->input->post('rooms'),
        'function_type' => $this->input->post('function_type'),
        'function_time' => $this->input->post('function_time'),
        'created_at'    => date('Y-m-d H:i:s')
    );

    $this->db->insert('sm_vendor_enquiry', $data);

    // Redirect hamesha best hota hai
    redirect('website/enquiry_success');
}

// 2. Success Page dikhane wala function
public function enquiry_success() {
    $data['title'] = "Enquiry Submitted Successfully";
    $this->loadPage('enquiry_success', $data);
}

  public function singlevendors($id = null)
  {
   //  echo PRE;
     //print_r($id);die;
    if ($id == null) {
      redirect('website/vendors');
    }

    $data['vendor'] = $this->db
      ->where('id', $id)
      ->get('sm_vendors')
      ->row();
    // echo PRE;
    // print_r();die;
    if (!$data['vendor']) {
      show_404();
    }

    $this->loadPage('singlevendors', $data);
  }

 
  
} // End of class