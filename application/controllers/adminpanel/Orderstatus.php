<?php
class Orderstatus extends CI_controller
{
	public function __construct()
	{
		parent::__construct();
		// $this->load->model('Sales_model');
		$this->load->model('Sales_model');
		// checklogin();
	}

	public function index()
	{

	
		$data['title'] = "Manage Orders | Kaunters";

		// Fetch data from sm_orders table
		$query = $this->db->get('sm_orders');
		$data['all_orders'] = ($query) ? $query->result_array() : array();
		
		
// Fetch all orders with user details
        $this->db->select('sm_orders.*, sm_users.full_name, sm_users.phone');
        $this->db->from('sm_orders');
        $this->db->join('sm_userss', 'sm_users.id = sm_orders.user_id');
        $data['all_orders'] = $this->db->get()->result_array();

       

		$this->load->view('admin/includes/header', $data);
		// This MUST match the path: application/views/admin/orders.php
		$this->load->view('admin/orders', $data);
		$this->load->view('admin/includes/footer');
	}
       


	public function users() {
        $data['title'] = "Registered Users | Kaunters";
        $data['all_users'] = $this->db->get('sm_userss')->result_array();

       // $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/userss_list', $data); 
       // $this->load->view('admin/includes/footer');
    }

	

	public function orderplace()
	{

		$data['title'] = 'Order Recieved';
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		// print_r($shopdetails); die;
		$shop_id = $shopdetails['id'];
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		if ($this->session->role == '1') {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.delivery_status' => 1), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();

			$this->template->load('adminpanel/sales/order', 'orderplace', $data);
		} else {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.shop_id' => $shop_id, 't1.delivery_status' => 1), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();
			// $this->load->view('adminpanel/sales/order','orderplace', $data);
			$this->template->load('adminpanel/sales/order', 'orderplace', $data);
		}
	}
	public function orderdispatch()
	{

		$data['title'] = 'Order Dispatch';
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		if ($this->session->role == '1') {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.delivery_status' => 2), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();

			$this->template->load('adminpanel/sales/order', 'orderdispatch', $data);
		} else {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.shop_id' => $shop_id, 't1.delivery_status' => 2), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();
			// $this->load->view('adminpanel/sales/order','orderdispatch', $data);
			$this->template->load('adminpanel/sales/order', 'orderdispatch', $data);
		}
	}
	public function outdelivery()
	{

		$data['title'] = 'Out For Delivery';
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		if ($this->session->role == '1') {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.delivery_status' => 3), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();

			$this->template->load('adminpanel/sales/order', 'out_of_delivery', $data);
		} else {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.shop_id' => $shop_id, 't1.delivery_status' => 3), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();
			// $this->load->view('adminpanel/sales/order','out_of_delivery', $data);
			$this->template->load('adminpanel/sales/order', 'out_of_delivery', $data);
		}
	}
	public function orderdelivered()
	{

		$data['title'] = 'Order Delivered';
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		if ($this->session->role == '1') {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.delivery_status' => 4), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();
			$this->template->load('adminpanel/sales/order', 'order_delivered', $data);
		} else {
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1', 't1.shop_id' => $shop_id, 't1.delivery_status' => 4), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['allstatus'] = $this->db->get_where('status', array('status' => '1'))->result_array();
			// $this->load->view('adminpanel/sales/order','order_delivered', $data);
			$this->template->load('adminpanel/sales/order', 'order_delivered', $data);
		}
	}
}
