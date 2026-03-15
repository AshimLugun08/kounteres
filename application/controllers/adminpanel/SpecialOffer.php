<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SpecialOffer extends CI_Controller {
	function __construct(){
		parent::__construct();
        checklogin();
    }
    
    public function add_offerpage(){
        $data['title'] = 'Special Offer';
        $data['breadcrumb'] = array('admin/'=>'Dashboard');        
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['userid'] = $this->session->user;
        $data['role']=$this->session->userdata('role');
        $user_id=$this->session->userdata('user');
        $discount_type = $this->Offer_model->getall_discount_typedata(array('status'=>'1'),'all','discount_type'); 
        if(!empty($discount_type)){ $discount_type_option = array(''=>'-- Select Type --');
            foreach($discount_type as $b){
                $discount_type_option[$b['id']] = "$b[type]"; 
            }
        }

        $data['discount_type'] = $discount_type_option;
        if($data['role']==1){
          $data['SpecialOffers'] = $this->Offer_model->getall_offersdata(array('t1.status'=>'1'),'all'); 
         }else{ 
          $data['SpecialOffers'] = $this->Offer_model->getall_offersdata(array('t1.status'=>'1','t1.userid'=>$user_id),'all');
        }
        
        $this->template->load('adminpanel/offer/','offer_page',$data);
    }

    public function SaveOffer(){
        $data = $this->input->post();
        unset($data['save_offer']);
        $data['userid'] = $this->session->user;
        $data['active'] = 0;
        $data['status'] = 1;
        $data['added_on'] = date("Y-m-d H:i:s");
        $offer_code['offer_code'] =  $data['offer_code'];
        $CheckOfferCode = $this->Offer_model->check_data('offers',$offer_code); 
        if($CheckOfferCode != 0){
           $this->session->set_flashdata('msg',"This Offer Code Already Used , Use Different!!");
           redirect('adminpanel/SpecialOffer/add_offerpage');
        } 
        $upload_path = './assets/uploads/coupon/';
        $allowed_types = 'gif|jpg|jpeg|png|GIF|JPG|JPEG|PNG';
        if ($_FILES['image']['name'] != '') {
          $upload_image = upload_file("image", $upload_path, $allowed_types, time());
          if ($upload_image != '') {
            $data['image'] = $upload_image['path'];
          }
        }
        $response = $this->Offer_model->save_data('offers',$data); 
        if($response == true){
            $this->session->set_flashdata('msg',"Offer Saved");
        }else{
            $this->session->set_flashdata('err_msg',"Offer Not Saved!!");
        }

        redirect('adminpanel/SpecialOffer/add_offerpage');
    }
   
    public function EditOffer(){
        $data['title'] = "Edit Offer";
        $id = $this->uri->segment(4);
        $data['breadcrumb'] = array('admin/'=>'Dashboard');        
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['userid'] = $this->session->user;
        $data['role'] = $this->session->userdata('role');
        $user_id = $this->session->userdata('user');
        $offerdata =  $this->Offer_model->getofferdata(array('t1.id'=>$id,'t1.status'=>'1'),'all'); 
        $discount_type = $this->Offer_model->getall_discount_typedata(array('status'=>'1'),'all','discount_type'); 
        if(!empty($discount_type)){
            $discount_type_option = array(''=>'--Select Type--');
            foreach($discount_type as $b){
                $discount_type_option[$b['id']] = "$b[type]"; 
            }
        }

        $data['current_offerdata'] = $offerdata;
        $data['discount_type'] = $discount_type_option;
        if($data['role']==1){
          $data['SpecialOffers'] = $this->Offer_model->getall_offersdata(array('t1.status'=>'1'),'all'); 
        }else{ 
          $data['SpecialOffers'] = $this->Offer_model->getall_offersdata(array('t1.status'=>'1','t1.userid'=>$user_id),'all');
        }
        $this->template->load('adminpanel/offer/','edit_offer_page',$data); 
    } 

   
    public function editSavedOffer(){
          $data = $this->input->post();
          unset($data['Edit_offer']);
          $where['id'] = $data['id'];
          
          $offer_code['offer_code'] =  $data['offer_code'];
          $CheckOfferCode = $this->Offer_model->check_data('offers',$offer_code); 
          if($CheckOfferCode != 1){
             $this->session->set_flashdata('msg',"This Offer Code Already Used , Use Different!!");
             redirect('adminpanel/SpecialOffer/EditOffer/'.$data['id']);
          } 
    
          $upload_path = './assets/uploads/coupon/';
          $allowed_types = 'gif|jpg|jpeg|png|GIF|JPG|JPEG|PNG';
          if ($_FILES['image']['name'] != '') {
          $upload_image = upload_file("image", $upload_path, $allowed_types, time());
          if ($upload_image != '') {
            $data['image'] = $upload_image['path'];
            }
          }
          $response = $this->Offer_model->Update_Data('offers',$data,$where);
          if($response == true){
              $this->session->set_flashdata('msg',"Offer Updated");
            }else{
              $this->session->set_flashdata('err_msg',"Offer Not Updated!!");
          } 
          redirect('adminpanel/SpecialOffer/EditOffer/'.$data['id']);
    }
  

   public function publishoffer(){
     $data = $this->input->post();
     $where['id'] = $data['id'];
     if($data['active'] == 0){
        $active =1;
       }else{
        $active =0;
     }         
     $response = $this->Offer_model->Update_Data('offers',array('active'=>$active),$where);
     echo $response;
   }
  
   public function deleteOffer(){
     $where = $this->input->post();
     $status = 0;
     $response = $this->Offer_model->Update_Data('offers',array('status'=>$status),$where);
     echo $response;
   }  

  

    
}