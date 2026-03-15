<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Delivery_panel extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        // check_and_setcookie();
    }

     public function delivery_list()
    {
        $data['title'] = "delivery list";
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        $userid = $this->session->user;
        // print_r($this->session->role);die;
       
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];

        if($this->session->role=='3'){
            // $orderdatalist = $this->Master_model->getall_deliverylist(array('t1.status' => '1','t1.admin_approve'=>0,'t11.delivery_id'=>$shop_id), 'all');
            $orderdatalist = $this->Master_model->getall_deliverylist(array('t1.status' => '1','t11.delivery_id'=>$shop_id), 'all');
            //    print_r($orderdatalist);die;
            $data['orderlist'] = $orderdatalist;  


        }
        // else{

        // }
        $this->template->load('adminpanel/delivery', 'delivery_list', $data);
    }
    public function delivery_status(){
      $id = $this->uri->segment(4);
        $query = $this->db->update('delivery',array('delivery_status'=>1),array('id'=>$id));
        if($query){
              $this->session->set_flashdata('msg', "Delivery Succesfully");
        }
        else{
              $this->session->set_flashdata('err_msg', "Not Delivered Succesfully");
        }
        redirect('admin/delivery_panel/delivery_list');
    }
    public function returnexchange(){

         $data['title'] = "Return & Exchange";
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
         $orderdatalist = $this->Master_model->getall_deliverylist(array('t1.status' => '1','t1.return_status>'=>'0','t1.return_status<='=>'2'), 'all');
            $data['orderlist'] = $orderdatalist;
           
       
        $this->template->load('adminpanel/delivery', 'return_exchange', $data);

    }
    public function admin_approve(){
        $id = $this->uri->segment(4);
        $query = $this->db->update('order',array('admin_approve'=>1),array('id'=>$id));
        if($query == true){
             $this->session->set_flashdata('msg', "Approved Succesfully");
         }else{
             $this->session->set_flashdata('err_msg', "Not Approved Succesfully");
         }
        redirect('admin/delivery_panel/returnexchange');
    }
    public function returnexchange_delivery(){
        $data['title'] = "Return Exchange Delivery";
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        if($this->session->role=='3'){
            $orderdatalist = $this->Master_model->getall_deliverylist(array('t1.status' => '1','t1.admin_approve'=>1,'t11.delivery_id'=>$shop_id), 'all');
            $data['orderlist'] = $orderdatalist;  

        }
        $this->template->load('adminpanel/delivery', 'return_exchange_delivery', $data);

    }


   public function return_delivery_status(){

    $id = $this->uri->segment(4);
   $query = $this->db->update('order',array('return_status'=>2),array('id'=>$id));
   if($query == true){
      $this->session->set_flashdata('msg', "Return Delivery Complete");

   }else{
      $this->session->set_flashdata('err_msg', "Return Delivery Not Completed");
   }

    redirect('admin/delivery_panel/returnexchange_delivery');
   }
   // public function giftoption(){
    
   // }
      
}
?>