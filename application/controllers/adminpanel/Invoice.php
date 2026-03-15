<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Invoice extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //checklogin();
    }
    public function new()
    {
        $data['title'] = 'Invoice';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
      
        $this->template->load('adminpanel/invoice', 'new', $data);
    }
    public function perfoma_invoice()
    {
        $data['title'] = 'Performa Invoice';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
      
        $this->template->load('adminpanel/invoice', 'perfoma', $data);
    }
    public function quotation()
    {
        $data['title'] = 'Quotation';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
      
        $this->template->load('adminpanel/invoice', 'quotation', $data);
    }
    public function dues_payment()
    {
        $data['title'] = 'Dues Payment';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
      
        $this->template->load('adminpanel/invoice', 'dues', $data);
    }
    public function confirmpayment(){
        $result=$this->input->post();
        $date=date('Y-m-d H:m:s');
		$text="";
        echo 123;
		if(isset($result['userorderid'])){
            $order_id=$result['userorderid'];
			$response=json_encode($result);
			$data=array("payment_details"=>$response);
			if($result['status']=="ACCEPTED" || $result['status']=="SUCCESS"){
				$data['payment_status']=1;
                $data['payment_date']=$date;
			}
            if($result['status']=="FAILED"){
				$data['payment_status']=0;
                $data['payment_date']=$date;
			}
			$this->db->update("payment",$data,array("order_id"=>$order_id));

			$text.="POST : ".$response;
		}	
        if($text!=''){
            //mail("bikash.kumar@brightcodess.com",PROJECT_NAME." Payment response","$text Date : ".date('Y-m-d H:i:s'));
        }
         if(!empty($text)){
                	$this->session->set_flashdata("msg","Payment Successfully !!");
                }else{
					$this->session->set_flashdata("err_msg","Payment Not Complete !!");
				}
       
	}
}