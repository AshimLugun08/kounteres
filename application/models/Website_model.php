<?php
class Website_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        //$this->db->db_debug = false;
    }


    public function addVendor($data)
    {
        // Validate required fields
        if (empty($data['vendorName'])  || empty($data['shopName']) || empty($data['shopName']) || empty($data['businessEmail']) || empty($data['password']) || empty($data['businessPhoneNumber'])) {
            return ['status' => false, 'message' => 'Required fields are missing'];
        }

        // Add timestamp
        $data['added_on'] = date('Y-m-d H:i:s');

        // Insert data into the database
        $insert = $this->db->insert('vendor', $data);

        if ($insert == true) {
            return ['status' => true, 'message' => 'Vendor added successfully'];
        } else {
            return ['status' => false, 'message' => 'Failed to add vendor'];
        }
    }

    public function addproduct($data)
    {
        $insert = $this->db->insert('addproduct', $data);

        if ($insert == true) {
            return ['status' => true, 'message' => 'Product added successfully'];
        } else {
            return ['status' => false, 'message' => 'Failed to add Product'];
        }
    }

    public function getproductlist()
    {
        if (!empty($_SESSION['venderlogindata']['id'])) {
            $this->db->select('t1.*,t2.brandName,t3.tag as tagName');
            $this->db->from('addproduct as t1');
            $this->db->join('brand as t2', 't1.brand=t2.id', 'left');
            $this->db->join('tag as t3', 't1.tag=t3.id', 'left');
            $this->db->where('shopid', $_SESSION['venderlogindata']['id']);
            return $this->db->get()->result_array();
        }
    }

    public function getproductlistall()
    {
        // $this->db->select('t1.*,t2.brandName,t3.tag as tagName');
        // $this->db->from('addproduct as t1');
        // $this->db->join('brand as t2','t1.brand=t2.id','left');
        // $this->db->join('tag as t3','t1.tag=t3.id','left');
        // print_r("hii");
        $this->db->select('t1.*, t3.name as category,t4.name as subcategory,t5.name as brand_name,t6.name as catname');
        $this->db->from('product as t1');
        // $this->db->join('product_detail as t2','t2.prod_id=t1.id','left');
        $this->db->join('subcategory as t3', 't3.id=t1.subcat_id', 'left');
        $this->db->join('lowcategory as t4', 't4.id=t1.lowcat_id', 'left');
        $this->db->join('category as t6', 't6.id=t1.cat_id', 'left');
        $this->db->join('brand as t5', 't1.brand_id=t5.id', 'left');
        $this->db->group_by('t1.pcode');
        $this->db->where(array('t1.status' => 1, 't6.id' => 1, 't1.publish_status' => 1));
        // $this->db->join('tag as t3','t1.tag=t3.id','left');
        // $result = $this->db->get();
        // print_r($this->db->last_query()); die;
        return $this->db->get()->result_array();
    }

    public function getproductlistrevall()
    {
        // $this->db->select('t1.*,t2.brandName,t3.tag as tagName');
        // $this->db->from('addproduct as t1');
        // $this->db->join('brand as t2','t1.brand=t2.id','left');
        // $this->db->join('tag as t3','t1.tag=t3.id','left');
        // $this->db->order_by('t1.id','desc');

        $this->db->select('t1.*, t3.name as category,t4.name as subcategory,t5.name as brand_name,t6.name as catname');
        $this->db->from('product as t1');
        // $this->db->join('product_detail as t2','t2.prod_id=t1.id','left');
        $this->db->join('subcategory as t3', 't3.id=t1.subcat_id', 'left');
        $this->db->join('lowcategory as t4', 't4.id=t1.lowcat_id', 'left');
        $this->db->join('category as t6', 't6.id=t1.cat_id', 'left');
        $this->db->join('brand as t5', 't1.brand_id=t5.id', 'left');
        $this->db->where(array('t1.status' => 1, 't6.id' => 2, 't1.publish_status' => 1));
        return $this->db->get()->result_array();
    }

    public function getproductlistgros()
    {
        // $this->db->select('t1.*,t2.brandName,t3.tag as tagName');
        // $this->db->from('addproduct as t1');
        // $this->db->join('brand as t2','t1.brand=t2.id','left');
        // $this->db->join('tag as t3','t1.tag=t3.id','left');
        // $this->db->order_by('t1.id','desc');

        $this->db->select('t1.*, t3.name as category,t4.name as subcategory,t5.name as brand_name,t6.name as catname');
        $this->db->from('product as t1');
        // $this->db->join('product_detail as t2','t2.prod_id=t1.id','left');
        $this->db->join('subcategory as t3', 't3.id=t1.subcat_id', 'left');
        $this->db->join('lowcategory as t4', 't4.id=t1.lowcat_id', 'left');
        $this->db->join('category as t6', 't6.id=t1.cat_id', 'left');
        $this->db->join('brand as t5', 't1.brand_id=t5.id', 'left');
        $this->db->where(array('t1.status' => 1, 't6.id' => 3, 't1.publish_status' => 1));
        return $this->db->get()->result_array();
    }

    public function getproductdatabyid($id)
    {
        $this->db->select('t1.*,t3.name as brandName');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't2.prod_id=t1.id', 'left');
        $this->db->join('brand as t3', 't1.brand_id=t3.id', 'left');
        // $this->db->join('tag as t3','t1.tag=t3.id','left');
        $this->db->where('t1.id', $id);
        return $this->db->get()->row_array();
    }

    public function categoryproductlist($product, $id)
    {
        // print_r($product); die;
        $this->db->select('t1.*,t3.name as brandName,t4.name as category,t5.name as subcategory,t6.name as catname');
        $this->db->from('product as t1');
        // $this->db->join('product_detail as t2','t2.prod_id=t1.id','left');
        $this->db->join('brand as t3', 't1.brand_id=t3.id', 'left');
        $this->db->join('subcategory as t4', 't3.id=t1.subcat_id', 'left');
        $this->db->join('lowcategory as t5', 't4.id=t1.lowcat_id', 'left');
        $this->db->join('category as t6', 't6.id=t1.cat_id', 'left');
        // $this->db->join('tag as t3','t1.tag=t3.id','left');
        $this->db->where('t1.subcat_id', $product);
        $this->db->where('t1.id<>', $id);
        $this->db->where('t1.publish_status', 1);
        // print_r("Hii"); die;
        return $this->db->get()->result_array();
    }

    public function getcategory($data = array())
    {

        //  return $this->db->get_where('category',array('status'=>1))->result_array();
        return $this->db->get_where('lowcategory', array('status' => 1, 'cat_id' => $data['cat'], 'subcat_id' => $data['subcat']))->result_array();
    }


    public function bookings()

    {

        $data['all_venues']   = $this->Venue_model->get_all_venues();

        $data['all_bookings'] = $this->Booking_model->get_all_bookings();

        $data['role']         = $this->session->userdata('role');

        $this->load->view('admin/bookings', $data);
    }

   

    public function getorder_detail($where)
    {
        $this->db->select('*');
        $this->db->from('order_items t1');
        $this->db->where($where);

        $query = $this->db->get();

        if ($query) {
            return $query->result_array();
        } else {
            return [];
        }
    }
   
    public function get_orders($user_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('sm_orders')->result_array();
    }

    public function get_order_items($order_id)
    {
        $this->db->where('order_id', $order_id);
        return $this->db->get('sm_order_items')->result_array();
    }
}
