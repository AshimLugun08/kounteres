<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Manage_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function insert_banner($data)
    {
        //            echo PRE;
        //    print_r($data);die;
        return $this->db->insert('banners', $data);
    }

    public function get_all_banners()
    {
        return $this->db->get('banners')->result();
    }
    public function delete_banner($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('banners');
    }

    public function get_banner_by_id($id)
    {
        return $this->db->get_where('banners', ['id' => $id])->row();
    }

    public function update_banner($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('banners', $data);
    }






    private $cat_table = 'categories';
    public function get_all_categories()
    {
        return $this->db->order_by('id', 'DESC')->get($this->cat_table)->result();
    }

    public function insert_category($data)
    {
        $this->db->insert($this->cat_table, $data);
    }

    public function get_category($id)
    {
        return $this->db->where('id', $id)->get($this->cat_table)->row();
    }

    public function update_category($id, $data)
    {
        $this->db->where('id', $id)->update($this->cat_table, $data);
    }

    public function delete_category($id)
    {
        $this->db->where('id', $id)->delete($this->cat_table);
    }

    public function get_all_subcategories()
    {
        $this->db->select('sub_category.*, category.name as category_name');
        $this->db->from('sub_category');
        $this->db->join('category', 'category.id = sub_category.category_id', 'left');
        return $this->db->get()->result();
    }

    // Insert new subcategory
    public function insert_subcategory($data)
    {
        $this->db->insert('sub_category', $data);
    }

    // Get single subcategory
    public function get_subcategory_by_id($id)
    {
        return $this->db->get_where('sub_category', ['id' => $id])->row();
    }

    // Update
    public function update_subcategory($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('sub_category', $data);
    }

    // Delete
    public function delete_subcategory($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('sub_category');
    }



    public function get_all_units()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('unit_price')->result();
    }

    // Insert new unit
    public function insert_unit($data)
    {
        return $this->db->insert('unit_price', $data);
    }

    // Get single unit by ID
    public function get_unit_by_id($id)
    {
        return $this->db->get_where('unit_price', ['id' => $id])->row();
    }

    // Update unit
    public function update_unit($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('unit_price', $data);
    }

    // Delete unit
    public function delete_unit($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('unit_price');
    }


    public function get_all_religion()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('religion')->result();
    }

    // Insert religion
    public function insert_religion($data)
    {
        return $this->db->insert('religion', $data);
    }

    // Get religion by ID
    public function get_religion_by_id($id)
    {
        return $this->db->get_where('religion', ['id' => $id])->row();
    }

    // Update religion
    public function update_religion($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('religion', $data);
    }

    // Delete religion
    public function delete_religion($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('religion');
    }


    // Get all ranges
    public function get_all_range()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('range')->result();
    }

    // Insert new range
    public function insert_range($data)
    {
        return $this->db->insert('range', $data);
    }

    // Get single range by ID
    public function get_range_by_id($id)
    {
        return $this->db->get_where('range', ['id' => $id])->row();
    }

    // Update range
    public function update_range($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('range', $data);
    }

    // Delete range
    public function delete_range($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('range');
    }


    // Fetch all card types
    public function get_all_card_types()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('card_type')->result();
    }

    // Insert new card type
    public function insert_card_type($data)
    {
        return $this->db->insert('card_type', $data);
    }

    // Get card type by ID
    public function get_card_type_by_id($id)
    {
        return $this->db->get_where('card_type', ['id' => $id])->row();
    }

    // Update card type
    public function update_card_type($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('card_type', $data);
    }

    // Delete card type
    public function delete_card_type($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('card_type');
    }



    // Get all customized cards
    public function get_all_customized_cards()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('customized_card')->result();
    }

    // Insert new customized card
    public function insert_customized_card($data)
    {
        return $this->db->insert('customized_card', $data);
    }

    // Get card by ID
    public function get_customized_card_by_id($id)
    {
        return $this->db->get_where('customized_card', ['id' => $id])->row();
    }

    // Update customized card
    public function update_customized_card($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('customized_card', $data);
    }

    // Delete customized card
    public function delete_customized_card($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('customized_card');
    }


    // Fetch all ceremonies
    public function get_all_ceremonies()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('ceremony')->result();
    }

    // Insert ceremony
    public function insert_ceremony($data)
    {
        return $this->db->insert('ceremony', $data);
    }

    // Get ceremony by ID
    public function get_ceremony_by_id($id)
    {
        return $this->db->get_where('ceremony', ['id' => $id])->row();
    }

    // Update ceremony
    public function update_ceremony($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('ceremony', $data);
    }

    // Delete ceremony
    public function delete_ceremony($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('ceremony');
    }

    // Get all styles
    public function get_all_styles()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('styles')->result_array();
    }

    // Insert style
    public function insert_style($data)
    {
        return $this->db->insert('styles', $data);
    }

    // Get style by ID
    public function get_style_by_id($id)
    {
        return $this->db->get_where('styles', ['id' => $id])->row();
    }

    // Update style
    public function update_style($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('styles', $data);
    }

    // Delete style
    public function delete_style($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('styles');
    }

    // ✅ Get all tooltips
    public function get_all_tooltips()
    {
        return $this->db->order_by('id', 'DESC')->get('tooltips')->result_array();
    }

    // ✅ Get single tooltip by ID
    public function get_tooltip_by_id($id)
    {
        return $this->db->get_where('tooltips', ['id' => $id])->row_array();
    }

    // ✅ Insert tooltip
    public function insert_tooltip($data)
    {
        return $this->db->insert('tooltips', $data);
    }

    // ✅ Update tooltip
    public function update_tooltip($id, $data)
    {
        return $this->db->where('id', $id)->update('tooltips', $data);
    }

    // ✅ Delete tooltip
    public function delete_tooltip($id)
    {
        return $this->db->where('id', $id)->delete('tooltips');
    }


    // Get all premades
    public function get_all_premades()
    {
        return $this->db->order_by('id', 'DESC')->get('premade')->result_array();
    }

    // Get one premade by ID
    public function get_premade_by_id($id)
    {
        return $this->db->get_where('premade', ['id' => $id])->row_array();
    }

    // Insert new premade
    public function insert_premade($data)
    {
        return $this->db->insert('premade', $data);
    }

    // Update premade
    public function update_premade($id, $data)
    {
        return $this->db->where('id', $id)->update('premade', $data);
    }

    // Delete premade
    public function delete_premade($id)
    {
        return $this->db->where('id', $id)->delete('premade');
    }



    // Get all themes
    public function get_all_themes()
    {
        return $this->db->order_by('id', 'DESC')->get('theme')->result_array();
    }

    // Get single theme by ID
    public function get_theme_by_id($id)
    {
        return $this->db->get_where('theme', ['id' => $id])->row_array();
    }

    // Insert new theme
    public function insert_theme($data)
    {
        return $this->db->insert('theme', $data);
    }

    // Update existing theme
    public function update_theme($id, $data)
    {
        return $this->db->where('id', $id)->update('theme', $data);
    }

    // Delete theme
    public function delete_theme($id)
    {
        return $this->db->where('id', $id)->delete('theme');
    }


    // Get all printing types
    public function get_all_printing_type()
    {
        return $this->db->order_by('id', 'DESC')->get('printing_type')->result_array();
    }

    // Get one printing type by ID
    public function get_printing_type_by_id($id)
    {
        return $this->db->get_where('printing_type', ['id' => $id])->row_array();
    }

    // Insert new printing type
    public function insert_printing_type($data)
    {
        return $this->db->insert('printing_type', $data);
    }

    // Update existing printing type
    public function update_printing_type($id, $data)
    {
        return $this->db->where('id', $id)->update('printing_type', $data);
    }

    // Delete printing type
    public function delete_printing_type($id)
    {
        return $this->db->where('id', $id)->delete('printing_type');
    }


    // Get all orientations
    public function get_all_orientation()
    {
        return $this->db->order_by('id', 'DESC')->get('orientation')->result_array();
    }

    // Get single orientation by ID
    public function get_orientation_by_id($id)
    {
        return $this->db->get_where('orientation', ['id' => $id])->row_array();
    }

    // Insert orientation
    public function insert_orientation($data)
    {
        return $this->db->insert('orientation', $data);
    }

    // Update orientation
    public function update_orientation($id, $data)
    {
        return $this->db->where('id', $id)->update('orientation', $data);
    }

    // Delete orientation
    public function delete_orientation($id)
    {
        return $this->db->where('id', $id)->delete('orientation');
    }

    // 🔹 Insert Product
    public function insert_product($data)
    {
        $this->db->insert('products', $data);
        return $this->db->insert_id();
    }

    // 🔹 Get All Products
    public function get_all_products()
    {
        return $this->db->order_by('id', 'DESC')->get('products')->result();
    }

    public function get_all_productsss()
    {
        $this->db->select('products.*, categories.name as category_name');
        $this->db->from('products');
        $this->db->join('categories', 'categories.id = products.category', 'left');
        $this->db->order_by('products.id', 'DESC');
        return $this->db->get()->result();
    }


    // 🔹 Get Product by ID
    public function get_prod_by_id($id)
    {
        $this->db->select('products.*, tooltips.name as tooltip_name');
        $this->db->from('products');
        $this->db->join('tooltips', 'tooltips.id = products.tooltip', 'left');
        $this->db->where('products.id', $id);
        return $this->db->get()->row();
    }
    public function get_product_by_id($id)
    {
        return $this->db->where('id', $id)->get('products')->row();
    }

    public function get_products_by_id($id)
    {
        $this->db->select('products.*, 
                       categories.name AS category_name, 
                       sub_category.sub_name AS subcategory_name');
        $this->db->from('products');
        $this->db->join('categories', 'categories.id = products.category', 'left');
        $this->db->join('sub_category', 'sub_category.id = products.subcategory', 'left');
        $this->db->where('products.id', $id);
        return $this->db->get()->row();
    }


    // 🔹 Update Product
    public function update_product($id, $data)
    {
        return $this->db->where('id', $id)->update('products', $data);
    }

    // 🔹 Delete Product
    public function delete_product($id)
    {
        return $this->db->where('id', $id)->delete('products');
    }

    public function get_subcategories_by_category($category_id)
    {
        return $this->db->where('category_id', $category_id)
            ->order_by('sub_name', 'ASC')
            ->get('sub_category')
            ->result();
    }

    // ✅ Fetch all laminations
    public function get_all_lamination()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('lamination')->result_array(); // You used array syntax in view
    }

    // ✅ Insert lamination
    public function insert_lamination($data)
    {
        return $this->db->insert('lamination', $data);
    }

    // ✅ Get lamination by ID
    public function get_lamination_by_id($id)
    {
        return $this->db->get_where('lamination', ['id' => $id])->row_array();
    }

    // ✅ Update lamination
    public function update_lamination($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('lamination', $data);
    }

    // ✅ Delete lamination
    public function delete_lamination($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('lamination');
    }

    public function get_all_shapes()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('shapes')->result_array();
    }

    public function insert_shape($data)
    {
        return $this->db->insert('shapes', $data);
    }

    public function get_shape_by_id($id)
    {
        return $this->db->get_where('shapes', ['id' => $id])->row_array();
    }

    public function update_shape($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('shapes', $data);
    }

    public function delete_shape($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('shapes');
    }
    // Get all pincodes
    public function get_all_pincode()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('pincode')->result_array();
    }

    // Insert pincode
    public function insert_pincode($data)
    {
        return $this->db->insert('pincode', $data);
    }

    // Get pincode by id
    public function get_pincode_by_id($id)
    {
        return $this->db->get_where('pincode', ['id' => $id])->row_array();
    }

    // Update pincode
    public function update_pincode($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('pincode', $data);
    }

    // Delete pincode
    public function delete_pincode($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('pincode');
    }


    public function get_all_deals()
    {
        return $this->db->order_by('id', 'DESC')->get('deals_of_the_day')->result();
    }

    public function insert_deals($data)
    {
        return $this->db->insert('deals_of_the_day', $data);
    }

    public function get_deals_by_id($id)
    {
        return $this->db->get_where('deals_of_the_day', ['id' => $id])->row();
    }

    public function update_deals($id, $data)
    {
        return $this->db->where('id', $id)->update('deals_of_the_day', $data);
    }

    public function delete_deals($id)
    {
        return $this->db->where('id', $id)->delete('deals_of_the_day');
    }


    // Insert data
    public function insert_user($table, $data)
    {
        return $this->db->insert($table, $data);
    }

    // Check existing user (email or mobile)
    public function check_existing($email, $mobile)
    {
        $this->db->where('email', $email);
        $this->db->or_where('mobile', $mobile);
        return $this->db->get('users')->row();
    }

    // Verify login from customer table
    public function verify_login($email)
    {
        return $this->db
            ->where('username', $email)   // email is stored as username
            ->where('status !=', 0)        // optional: ignore deleted users
            ->limit(1)
            ->get('sm_customer_login')
            ->row();
    }

    public function insert_customer_detail($data)
    {
        return $this->db->insert('customer_detail', $data);
    }
    public function insert_customer($data)
    {
        $this->db->insert('customer_login', $data);
        return $this->db->insert_id();
    }

    public function verify_otp()
    {
        $email = $this->session->userdata('otp_email');
        $otp   = $this->input->post('otp');

        $user = $this->db
            ->where('username', $email)
            ->where('otp_value', $otp)
            ->where('otp_created >=', date('Y-m-d H:i:s', strtotime('-5 minutes')))
            ->get('sm_customer_login')
            ->row();

        if ($user) {
            // OTP verified
            $this->db
                ->where('id', $user->id)
                ->update('sm_customer_login', ['otp_value' => NULL]);

            $this->session->set_flashdata('success', 'OTP Verified Successfully!');
            redirect('website/login');
        } else {
            $this->session->set_flashdata('error', 'Invalid or Expired OTP');
            redirect('website/verify_otp');
        }
    }


    public function check_customer_exists($email, $mobile)
    {
        return $this->db
            ->group_start()
            ->where('username', $email)
            ->or_where('mobile', $mobile)
            ->group_end()
            ->get('sm_customer_login')
            ->row();
    }


    public function get_user($id)
    {
        return $this->db
            ->select('
            l.id as login_id,
            l.username,
            l.mobile,
            l.status as login_status,

            d.id as detail_id,
            d.name,
            d.email,
            d.mobile_no,
            d.image_path,
            d.address,
            d.city,
            d.state,
            d.status as profile_status
        ')
            ->from('customer_login l')
            ->join('customer_detail d', 'd.member_id = l.id', 'left')
            ->where('l.id', $id)
            ->get()
            ->row();
    }

    // public function get_user($id)
    // {
    //     return $this->db->where('id', $id)->get('user')->row();
    // }

    public function update_user($id, $data)
    {
        return $this->db->where('id', $id)->update('user', $data);
    }

    public function get_all_customers()
    {
        return $this->db->order_by('id', 'DESC')->get('user')->result();
    }
    public function update_customer($id, $data)
    {
        return $this->db->where('id', $id)->update('user', $data);
    }
    public function get_total_customers()
    {
        return $this->db->count_all('user');
    }

    public function get_customers_last_week()
    {
        $one_week_ago = date('Y-m-d H:i:s', strtotime('-7 days'));

        return $this->db
            ->where('created_at >=', $one_week_ago)
            ->count_all_results('user');
    }



    public function get_products_by_religion($type)
    {
        // Fetches items based on the 'religion' column (muslim, sikh, etc.)
        $this->db->where('religion', $type);
        $query = $this->db->get('sm_products');
        return $query->result_array(); // Ensures results are compatible with your foreach loops
    }

    public function get_customer_orders($cust_id)
    {
        return $this->db
            ->where('user_id', $cust_id)
            ->order_by('id', 'DESC')
            ->get('sm_orders')
            ->result_array();
    }
    public function get_all_orders()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get('sm_orders')
            ->result_array();   // IMPORTANT
    }



    public function insert_order($data)
    {
        return $this->db->insert('tbl_orderss', $data);
    }

    public function get_customer_orderss($cust_id)
    {
        return $this->db->where('cust_id', $cust_id)
            ->order_by('id', 'DESC')
            ->get('tbl_orderss')
            ->result_array();
    }

    // Save Order
    public function save_order($orderData, $orderItems)
    {

        $this->db->insert('sm_orders', $orderData);

        $order_id = $this->db->insert_id();

        foreach ($orderItems as $item) {

            $item['order_id'] = $order_id;

            $this->db->insert('sm_order_items', $item);
        }

        return $order_id;
    }

    public function get_order_items($order_id)
    {
        return $this->db
            ->where('order_id', $order_id)
            ->get('sm_order_items')
            ->result_array();
    }

    //----////----vemdors----////


    public function get_all_venues()
    {
        // Make sure this matches your database table name exactly!
        $query = $this->db->get('tbl_venues');

        if ($query) {
            return $query->result_array();
        }
        return array(); // Return empty array if query fails
    }

    public function insert_demo_cart($data)
    {
        // Saves the demo request into our new table
        return $this->db->insert('sm_demo_cart', $data);
    }


    public function get_demo_cart_items()
    {

        return $this->db
            ->where('user_id', $this->session->userdata('user_id') ?? 1)
            ->get('sm_demo_cart')
            ->result_array();
    }
    public function delete_demo_item($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('sm_demo_cart');
    }

    public function empty_demo_cart()
    {
        // This removes all rows from the sm_demo_cart table
        return $this->db->empty_table('sm_demo_cart');
    }
    public function demo_cart()
    {
        $data['cart_items'] = $this->db->get('sm_demo_cart')->result_array();
        $this->load->view('website/demo_cart', $data);
    }
    public function remove_demo_cart($id)
    {
        $this->db->delete('sm_demo_cart', ['id' => $id]);
        redirect('website/demo_cart');
    }
    public function update_demo_cart()
    {
        $id = $this->input->post('id');
        $qty = $this->input->post('quantity');

        $this->db->where('id', $id);
        $this->db->update('sm_demo_cart', ['quantity' => $qty]);

        redirect('website/demo_cart');
    }

    public function get_booked_demos()
    {
        //  table 'sm_demo_cart'  'demo_requests' 
        $this->db->select('*');
        $this->db->from('sm_demo_cart');
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }
    public function get_orders()
    {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('sm_orders')->result_array();
    }



    public function get_venues()
    {
        return $this->db->get('sm_venues')->result_array();
    }


    //public function get_bookings($venue_id = null, $lawn_id = null)
    // {
    //  if ($venue_id) {
    //       $this->db->where('venue_id', $venue_id);
    //    }

    //  if ($lawn_id) {
    //     $this->db->where('lawn_id', $lawn_id);
    // }

    //  return $this->db->get('sm_venue_bookings')->result_array();
    // }

    public function get_bookings()
    {
        $this->db->select('*');
        $this->db->from('sm_venue_bookings');

        return $this->db->get()->result_array();
    }

    public function check_booking($venue_id, $lawn, $date)
    {
        $this->db->where('venue_id', $venue_id);
        $this->db->where('lawn_name', $lawn);
        $this->db->where('booking_date', $date);
        return $this->db->get('sm_venue_bookings')->row();
    }

    public function save_booking($data)
    {
        return $this->db->insert('sm_venue_bookings', $data);
    }

   public function get_venue_bookings() {
    // This assumes your table name is sm_bookings. 
    // Check your phpMyAdmin to confirm the exact table name.
    return $this->db->get('sm_bookings')->result_array();
}
// 1. To Fetch Data (Django: OfflineBooking.objects.all())
public function get_offline_bookings() {
    return $this->db->get('sm_offline_bookings')->result_array();
}

// 2. To Save Data (Django: OfflineBooking.objects.create())
public function save_offline_booking($data) {
    return $this->db->insert('sm_offline_bookings', $data);
}


}
