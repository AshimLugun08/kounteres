<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //checklogin();
    }
    public function order_pay()
    {
        $data['title'] = 'Order Pay';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
      
        $this->template->load('adminpanel/payment', 'order_pay', $data);
    }

    public function invoice_pay()
    {
        $data['title'] = 'Invoice Pay';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
       
        $this->template->load('adminpanel/payment', 'invoice_pay', $data);
    }
    public function invoice_pay_report()
    {
        $data['title'] = 'Invoice Pay Report';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
       
        $this->template->load('adminpanel/payment', 'invoic_pay_rep', $data);
    }
    public function po_pay_report()
    {
        $data['title'] = 'PO Pay Report';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
      
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
       
        $this->template->load('adminpanel/payment', 'po_pay_rep', $data);
    }
}
