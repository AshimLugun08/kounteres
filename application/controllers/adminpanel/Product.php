<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //checklogin();
    }

    public function addproduct()
    {
        $data['title'] = 'Add Product';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
        $data['ckeditor'] = true;
        $data['switchery'] = true;
        $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
        $maincatoption = array();
        $maincatoption[''] = '-- Select Main Category --';
        if (!empty($categorylist)) {
            foreach ($categorylist as $list) {
                $maincatoption[$list['id']] = $list['name'];
            }
        }
        $data['maincatoption'] = $maincatoption;
        $gstratelist = $this->Master_model->getall_gstrate(array('status' => '1'), 'all');
        $gstrateoption = array();
        $gstrateoption[''] = '-- Select Gst Rate --';
        if (!empty($gstratelist)) {
            foreach ($gstratelist as $list) {
                $gstrateoption[$list['rate']] = $list['gst_name'];
            }
        }
        $categorylistt = $this->Master_model->getall_subcategoryup(array('t1.status' => '1', 't1.type' => 'simple'), 'all');
        $category = array();
        $category[''] = '-- Select Main Category --';
        // if (!empty($categorylistt)) {
        //     foreach ($categorylistt as $list) {
                
        //         $category[$list['id']] = $list['name'];
        //     }
        // }
        $data['category']=$category;
        $data['gstrateoption'] = $gstrateoption;
        $data['subcatoption'] = array('' => "-- Select Sub Category --");
        $data['lowcatoption'] = array('' => "-- Select Low Category --");
        $data['brandoption'] = array('' => "-- Select Brand --");
        $data['subcatlist'] = $this->Master_model->getall_subcategory(array('t1.status' => '1'), 'all');
        $this->template->load('adminpanel/product/', 'add', $data);
    }
    public function ajax_getsubcategory()
    {
        $catid = $this->input->post('catid');
        $subcategorylist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $catid, 't1.status' => '1'), 'all');
        $option = array();
        $subcatoption = '<option value="">-- Select Sub Category --</option>';
        if (!empty($subcategorylist)) {
            foreach ($subcategorylist as $list) {
                $subcatoption .= "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
            }
        }
        $option['subcat'] = $subcatoption;
        $attributelist = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.cat_id'=>$catid),'all');
        $attr_option = "<option value=' '>-- Select Attribute --</option>";
        if(!empty($attributelist)){
            foreach($attributelist as $attribute){
                $attr_option .="<option value='".$attribute['id']."'>".$attribute['name']."</option>";
            }
        }
        $option['attribute'] =$attr_option;
        $brandlist = $this->Master_model->getall_brand(array('t1.status'=>'1','t1.cat_id'=>$catid),'all');
        $brand_option = "<option value=' '>-- Select Brand --</option>";
        if(!empty($brandlist)){
            foreach($brandlist as $brand){
                $brand_option .="<option value='".$brand['id']."'>".$brand['name']."</option>";
            }
        }
        $option['brand'] =$brand_option;
        echo json_encode($option);
    }
  
    public function ajax_getattributevalue(){
        $attrid = $this->input->post('attrid');
        $index = $this->input->post('index');
        // echo $attrid;
        // echo $index;

        // $attributedata = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.id'=>$attrid),'single');
        $attributedata = $this->Master_model->getall_attributeup(array('t1.status'=>'1','t1.id'=>$attrid),'single');
        // echo  $attributedata;
        $attrvalue_option = "<select name='attr_value[$index][]' class='form-control attr_value' multiple='true'>";
        if(!empty($attributedata)){            
            $attributevalue = $attributedata['value'];
            $attributevalue_id = $attributedata['attrvalue_id'];
            $attributearray = json_decode($attributevalue);
            $attributearray_id = json_decode($attributevalue_id);
            if(!empty($attributearray)){
                foreach($attributearray as $key=>$attribute){
                    $attrvalue_option .= "<option value='$attributearray_id[$key]'>$attribute</option>";
                }
            }
        }
        $attrvalue_option .= '</select>'; 
        echo $attrvalue_option;
    }
    public function ajax_getlowcategory()
    {
        $subcatid = $this->input->post('subcat');
        $catid = $this->input->post('catid');
        $option = array();
        $lowcategorylist = $this->Master_model->getall_lowcategory(array('t1.cat_id' => $catid,'t1.subcat_id' => $subcatid, 't1.status' => '1'), 'all');
        $lowcategoryoption = '<option value="">-- Select Low Category --</option>';
        if (!empty($lowcategorylist)) {
            foreach ($lowcategorylist as $list) {
                $lowcategoryoption .= "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
            }
        }
        $option['lowcat'] = $lowcategoryoption;

        // $option['subcat'] = $subcatoption;
       

        echo json_encode($option);
    }
    public function ajax_getlowcategoryup()
    {
        $subcatid = $this->input->post('subcat');
        // $catid = $this->input->post('catid');
        $option = array();
        // $lowcategorylist = $this->Master_model->getall_lowcategory(array('t1.cat_id' => $catid,'t1.subcat_id' => $subcatid, 't1.status' => '1'), 'all');
         $lowcategorylist = $this->Master_model->getall_lowcategoryup(array('t1.subcat_id' => $subcatid, 't1.status' => '1'), 'all');
        //  echo $this->db->last_query();die;
        $lowcategoryoption = '<option value="">-- Select Sub Category --</option>';
        if (!empty($lowcategorylist)) {
            foreach ($lowcategorylist as $list) {
                $lowcategoryoption .= "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
            }
        }
        $attributelist = $this->Master_model->getall_attributeup(array('t1.status'=>'1','t1.cat_id'=>$subcatid),'all');
        $attr_option = "<option value=' '>-- Select Attribute --</option>";
        if(!empty($attributelist)){
            foreach($attributelist as $attribute){
                $attr_option .="<option value='".$attribute['id']."'>".$attribute['name']."</option>";
            }
        }
        $option['attribute'] =$attr_option;
        $brandlist = $this->Master_model->getall_brand(array('t1.status'=>'1','t1.cat_id'=>$subcatid),'all');
        $brand_option = "<option value=' '>-- Select Brand --</option>";
        if(!empty($brandlist)){
            foreach($brandlist as $brand){
                $brand_option .="<option value='".$brand['id']."'>".$brand['name']."</option>";
            }
        }
        $option['brand'] =$brand_option;

        $option['lowcat'] = $lowcategoryoption;
        echo json_encode($option);
    }
    public function ajax_getdistrict()
    {
        $stateid = $this->input->post('stateid');
        $option = array();
        foreach ($stateid as $id) {
            $district = $this->Master_model->getall_district(array('status' => '1', 'state_id' => $id, 'type' => 'district'), 'all');
            $all_district[] = $district;
        }
        //echo PRE;print_r($all_district);die;
        $districtlist = array();
        if (!empty($all_district)) {

            foreach ($all_district as $arr) {
                foreach ($arr as $district) {

                    $sdis = $district['state_id'];
                    if (in_array($sdis, $stateid)) {
                        $districtlist[] = $district;
                    }
                }
            }
        }
        $districtoption = '<option value="">-- Select Multiple District--</option>';
        // $districtoption .= '<option value="select_all">Select All</option>';
        if (!empty($districtlist)) {
            foreach ($districtlist as $list) {
                $districtoption .= "<option value='" . $list['id'] . "' >" . ucfirst($list['name']) . "</option>";
            }
        }
        $option['district'] = $districtoption;
        echo json_encode($option);
    }
    public function ajax_getcity()
    {
        $districtid = $this->input->post('districtid');
        $stateid = $this->input->post('stateid');
        $option = array();
        $cityoption = '<option value="">-- Select Multiple Pincode--</option>';
        if (in_array("select_all", $districtid)) {
            unset($districtid['0']);
            foreach ($stateid as $id) {
                $city = $this->Master_model->getall_city(array('status' => '1', 'state_id' => $id, 'type' => 'city'), 'all');
                $all_city[] = $city;
                $district = $this->Master_model->getall_district(array('status' => '1', 'id' => $id, 'type' => 'district'),'single');
                $cityoption .= '<option value="'.$district['id'].'">Select All From '.$district['name'].'</option>';
            }
            //     foreach($stateid as $id){
            //         $district = $this->Master_model->getall_district(array('status' => '1', 'state_id' => $id,'type'=>'district'), 'all');
            //             $alldistrict[]=$district;

            //         }

            // if(!empty($alldistrict)){
            //     foreach($alldistrict as $dis)
            //     {
            //     foreach($dis as $id){


            //             $districtid[]=$id['id'];
            //     }

            //     }

            // }


            $citylist = array();
            if (!empty($all_city)) {

                foreach ($all_city as $arr) {
                   
                    foreach ($arr as $city) {
                        $citylist[] = $city;
                    }
                }
            }
            
            if (!empty($citylist)) {
                foreach ($citylist as $list) {
                    $cityoption .= "<option value='" . $list['id'] . "' >" . ucfirst($list['name']) . " ( " . $list['pincode'] . " ) </option>";
                }
            }
            $option['city'] = $cityoption;
        } else {
            $option = array();
            $cityoption = '<option value="">-- Select Multiple Pincode--</option>';
            foreach ($districtid as $id) {
                $city = $this->Master_model->getall_city(array('status' => '1', 'district_id' => $id, 'type' => 'city'), 'all');
                $all_city[] = $city;
                $district = $this->Master_model->getall_district(array('status' => '1', 'id' => $id, 'type' => 'district'),'single');
                $cityoption .= '<option value="'.$district['id'].'">Select All From '.$district['name'].'</option>';
            }
           

            $citylist = array();
            if (!empty($all_city)) {

                foreach ($all_city as $arr) {
                    foreach ($arr as $city) {

                        $scity = $city['district_id'];
                        if (in_array($scity, $districtid)) {
                            $citylist[] = $city;
                        }
                    }
                }
            }
            
            if (!empty($citylist)) {
                foreach ($citylist as $list) {
                    $cityoption .= "<option value='" . $list['id'] . "' >" . ucfirst($list['name']) . " ( " . $list['pincode'] . " ) </option>";
                }
            }
            $option['city'] = $cityoption;
        }
        //echo PRE;print_r($districtid);die;

        echo json_encode($option);
    }

    public function ajax_calvariant()
    {
        $variant = $this->input->post('variant');
        echo count($variant);
    }

    public function addproducts()
    {
        $data = $this->input->post();
        // print_r($data); die;
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        $data['role'] = $this->session->role;
        $data['shop_id']=$shop_id;
        unset($data['addproducts']);
        //echo PRE; print_r($data);die;
        if(empty($data['attr_price'])){
            $this->session->set_flashdata('err_msg', "Please Generate Price Table");
            redirect("admin/product/addnew");
        }
        $images = $_FILES['variant_image'];
        $upload_path = './assets/images/admin/product';
        $allowed_types = 'jpg|jpeg|png';
        if (!empty($images)) {
           
            foreach ($images['name'] as $key => $image_name){
                if(($images['size'][$key] >= 102464) || ($images['size'][$key] <= 91161)){
                $_FILES['multi']['name'] = $image_name;
                $_FILES['multi']['type'] = $images['type'][$key];
                $_FILES['multi']['tmp_name'] = $images['tmp_name'][$key];
                $_FILES['multi']['error'] = $images['error'][$key];
                $_FILES['multi']['size'] = $images['size'][$key];
                $status = upload_file('multi', $upload_path, $allowed_types, time(), 3000);
                if ($status != '') {
                    $path[] = $status['path'];
                }
            }else{
                $this->session->set_flashdata('err_msg', "Please Select size 300 X 279 !!!");
                 redirect('admin/product/addproduct');
            }
            }
      $data['path']=json_encode($path,true);

        }
        $status = $this->Master_model->saveproduct($data);
        //echo $this->db->last_query();die;
        if ($status == true) {
            $this->session->set_flashdata('msg', "$status[msg]");
        } else {
            $this->session->set_flashdata('err_msg', "$status[msg]");
        }
        redirect('admin/product/addproduct');
    }

    public function productlist()
    {

        $data['title'] = 'Product List';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['role'] = $this->session->role;
        if ( $data['role']== 1) {
            $time1 = microtime(true);
            // $data['productlist'] = $this->Master_model->getall_productforlist(array('t1.status' => '1', 't5.status' => '1', 't5.attr_primary' => '1'), 'all', '', array('t1.id'));
            $data['productlist'] = $this->Master_model->getall_productforlistup(array('t1.status' => '1', 't5.status' => '1', 't5.attr_primary' => '1'), 'all', array('t1.id', 'desc'), array('t1.id'));
            $this->template->load('adminpanel/product/', 'viewlist', $data);
       } else{
            $userid = $this->session->user;
            $shopdata = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
            $shop_id = $shopdata['id'];
            // $data['productlist'] = $this->Master_model->getall_productforlist(array('t1.status' => '1', 't1.shop_id' => $shop_id, 't5.status' => '1'), 'all', '', array('id'));
            $data['productlist'] = $this->Master_model->getall_productforlistup(array('t1.status' => '1', 't1.shop_id' => $shop_id, 't5.status' => '1'), 'all', array('t1.id', 'desc'), array('id'));
            $this->template->load('adminpanel/product/', 'viewlist', $data);
        }
    }
    public function productreview(){
         $data['title'] = 'Product Review';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['productreview'] = $this->Master_model->getall_productreview(array('t1.status' => '1'));

         
        $this->template->load('adminpanel/product/', 'productreview', $data);

    }
    public function aprrovedreview(){
        $data['title'] = 'Approved Product Review';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['approvedproduct'] = $this->Master_model->getall_productreview(array('t1.status' => '2'));
        $this->template->load('adminpanel/product','approvedreview',$data);

    }
    public function publishproduct()
    {
        $pid = $this->input->post('id');
        $status = $this->input->post('status');
        echo $this->Master_model->update_publish_product($pid, $status);
    }

    
    public function publishproductbestsell()
    {
        $pid = $this->input->post('id');
        $status = $this->input->post('status');
        echo $this->Master_model->update_publish_productbestsell($pid, $status);
    }
    
    public function productdetail()
    {
        $pid = $this->uri->segment('4');
        if (!empty($pid)) {
            $data['title'] = 'Edit Description';
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['select2'] = true;
            $data['datatable'] = true;
            $data['switchery'] = true;
            $data['ckeditor'] = true;
            $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');

            $maincatoption = array();
            $maincatoption[''] = '-- Select Main Category --';
            if (!empty($categorylist)) {
                foreach ($categorylist as $list) {
                    $maincatoption[$list['id']] = $list['name'];
                }
            }
            $data['maincatoption'] = $maincatoption;
            $gstratelist = $this->Master_model->getall_gstrate(array('status' => '1'), 'all');
            $gstrateoption = array();
            $gstrateoption[''] = '-- Select Gst Rate --';
            if (!empty($gstratelist)) {
                foreach ($gstratelist as $list) {
                    $gstrateoption[$list['rate']] = $list['gst_name'];
                }
            }
            $data['gstrateoption'] = $gstrateoption;
            $subcatlist = $this->Master_model->getall_subcategory(array('t1.status' => '1'), 'all');

            $subcatoption = array();
            $subcatoption[''] = '-- Select Sub Category --';
            if (!empty($subcatlist)) {
                foreach ($subcatlist as $list) {
                    $subcatoption[$list['id']] = $list['name'];
                }
            }
            $data['subcatoption'] = $subcatoption;
          

            $brandlist = $this->Master_model->getall_brand(array('t1.status' => '1'), 'all');
            $brandoption = array();
            $brandoption[''] = '-- Select Brand --';
            if (!empty($brandlist)) {
                foreach ($brandlist as $list){
                    $brandoption[$list['id']] = $list['name'];
                }
            }
            $data['brandoption'] = $brandoption;
            //$data['subcatlist'] = $this->Master_model->getall_subcategory(array('t1.status' => '1'), 'all');
            $role = $this->session->role;
            if ($role == 1) {
                $productdata = $this->Master_model->getall_productdata(array('md5(t1.id)' => md5($pid), 't1.status' => '1', 't5.status' => '1','t5.prod_id' => $pid), 'single', '', '', '');
                $data['productdata'] = $productdata;

                
                $data['attributelist'] = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.cat_id'=>$productdata['cat_id']),'all');
                // echo PRE;print_r($data);die;       
                $this->template->load('adminpanel/product/', 'add_desp', $data);
            } else{
                $userid = $this->session->user;
                $shopdata = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
                $shop_id = $shopdata['id'];
                $productdata = $this->Master_model->getall_productdata(array('md5(t1.id)' => md5($pid), 't1.status' => '1','t1.shop_id' => $shop_id, 't5.shop_id' => $shop_id,'t5.prod_id' => $pid, 't5.status' => '1'), 'single', '', '', '');
                $data['productdata'] = $productdata;
                $data['attributelist'] = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.cat_id'=>$productdata['cat_id']),'all');      
                $this->template->load('adminpanel/product/', 'add_desp', $data);
            }
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function save_productdetail()
    {
        $data = $this->input->post();
        $images = $_FILES['variant_image'];
        $upload_path = './assets/images/admin/product';
        $allowed_types = 'jpg|jpeg|png';
        if (!empty($images)){
            foreach ($images['name'] as $key => $image_name){
                $_FILES['multi']['name'] = $image_name;
                $_FILES['multi']['type'] = $images['type'][$key];
                $_FILES['multi']['tmp_name'] = $images['tmp_name'][$key];
                $_FILES['multi']['error'] = $images['error'][$key];
                $_FILES['multi']['size'] = $images['size'][$key];
                $status = upload_file('multi', $upload_path, $allowed_types, time(), 3000);
                if ($status['status']==true) {
                    $path[] = $status['path'];
                }
            }
            if(!empty($path)){
            $path1=(array)json_decode($data['prev_img']);
            $upd_path=array_merge($path,$path1);
            $data['path']=json_encode($upd_path,true);
            }
        }
        unset($data['prev_img']);
        $status = $this->Master_model->save_productdetail($data);
        if ($status) {
            $this->session->set_flashdata('msg', "Product Description Added Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/product/productlist');
    }
    public function editproduct()
    {
        $pid = $this->uri->segment('4');
        if (!empty($pid)) {
            $data['title'] = 'Edit Product';
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['select2'] = true;
            $data['datatable'] = true;
            $data['switchery'] = true;
            $data['ckeditor'] = true;
            $categorylist = $this->Master_model->getall_category(array('status' => '1'), 'all');
            $maincatoption = array();
            $maincatoption[''] = '-- Select Main Category --';
            if (!empty($categorylist)) {
                foreach ($categorylist as $list) {
                    $maincatoption[$list['id']] = $list['name'];
                }
            }
            $data['maincatoption'] = $maincatoption;
            $gstratelist = $this->Master_model->getall_gstrate(array('status' => '1'), 'all');
            $gstrateoption = array();
            $gstrateoption[''] = '-- Select Gst Rate --';
            if (!empty($gstratelist)) {
                foreach ($gstratelist as $list) {
                    $gstrateoption[$list['rate']] = $list['gst_name'];
                }
            }
            $data['gstrateoption'] = $gstrateoption;
            $subcatlist = $this->Master_model->getall_subcategoryup(array('t1.status' => '1'), 'all');
            $subcatoption = array();
            $subcatoption[''] = '-- Select Sub Category --';
            if (!empty($subcatlist)) {
                foreach ($subcatlist as $list) {
                    $subcatoption[$list['id']] = $list['name'];
                }
            }
            $data['subcatoption'] = $subcatoption;
            $brandlist = $this->Master_model->getall_brand(array('t1.status' => '1'), 'all');
            $brandoption = array();
            $brandoption[''] = '-- Select Brand --';
            if (!empty($brandlist)) {
                foreach ($brandlist as $list){
                    $brandoption[$list['id']] = $list['name'];
                }
            }
            $data['brandoption'] = $brandoption;
            $role = $this->session->role;
            if ($role == 1) {
                $productdata = $this->Master_model->getall_productforlistup(array('t1.id'=>$pid, 't1.status' => '1', 't5.status' => '1', 't5.attr_primary' => '1'), 'all', '', array('t1.id'));
                $data['productdata'] = $productdata;
                $lowcatlist = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1','t3.id'=>$productdata[0]['subcat_id']), 'all');
                $lowcatoption = array();
                $lowcatoption[''] = '-- Select Sub Category --';
                if (!empty($lowcatlist)) {
                    foreach ($lowcatlist as $list){
                        $lowcatoption[$list['id']] = $list['name'];
                    }
                }
                $data['lowcatoption'] = $lowcatoption;
                $data['attributelist'] = $this->Master_model->getall_attributeup(array('t1.status'=>'1','t1.cat_id'=>$productdata[0]['subcat_id']),'all');  
                //  echo PRE;print_r($data['attributelist']);die;  
                // echo PRE;
                // print_r($data);die;
                $this->template->load('adminpanel/product/', 'edit', $data);
            } else{
                $userid = $this->session->user;
                $shopdata = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
                $shop_id = $shopdata['id'];
                $productdata = $this->Master_model->getall_productforlistup(array('t1.id'=>$pid, 't1.status' => '1', 't5.status' => '1', 't5.attr_primary' => '1'), 'all', '', array('t1.id'));
                // $productdata = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
                $data['productdata'] = $productdata;
                $lowcatlist = $this->Master_model->getall_lowcategoryup(array('t1.status' => '1','t3.id'=>$productdata[0]['subcat_id']), 'all');
                $lowcatoption = array();
                $lowcatoption[''] = '-- Select Sub Category --';
                if (!empty($lowcatlist)) {
                    foreach ($lowcatlist as $list){
                        $lowcatoption[$list['id']] = $list['name'];
                    }
                }
                $data['lowcatoption'] = $lowcatoption;
                $data['attributelist'] = $this->Master_model->getall_attributeup(array('t1.status'=>'1','t1.cat_id'=>$productdata[0]['subcat_id']),'all');  
                // $data['attributelist'] = $this->Master_model->getall_attributeup(array('t1.status'=>'1','t1.cat_id'=>$productdata[0]['cat_id']),'all');   
                     
            
                $this->template->load('adminpanel/product/', 'edit', $data);
            }
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function update_product()
    {
        $data = $this->input->post();
        $images = $_FILES['variant_image'];
        $upload_path = './assets/images/admin/product';
        $allowed_types = 'jpg|jpeg|png';
        if (!empty($images)) {
           
            foreach ($images['name'] as $key => $image_name){
                if(($images['size'][$key] >= 102464) || ($images['size'][$key] <= 91161)){
                $_FILES['multi']['name'] = $image_name;
                $_FILES['multi']['type'] = $images['type'][$key];
                $_FILES['multi']['tmp_name'] = $images['tmp_name'][$key];
                $_FILES['multi']['error'] = $images['error'][$key];
                $_FILES['multi']['size'] = $images['size'][$key];
                $status = upload_file('multi', $upload_path, $allowed_types, time(), 3000);
                if ($status != '') {
                    $path[] = $status['path'];
                }
            }else{
                $this->session->set_flashdata('err_msg', "Please Select size 300 X 279 !!!");
                 redirect('admin/product/addproduct');
            }
            }
            // print_r($path);die;
            if(!empty($path[0])){
      $data['path']=json_encode($path,true);
            }else{
                $data['path']="";
            }

        }else{
            $data['path']="";

        }
      
        $status = $this->Master_model->update_product($data);
        if ($status) {
            $this->session->set_flashdata('msg', "Product Updated Succesfully!");
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
        }
        redirect('admin/product/productlist');
    }
   

    public function delete_variant()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Master_model->delete_variant($postdata);
            echo $status;
        } else {
            echo false;
        }
    }

    public function save_variantqty()
    {
        $postdata = $this->input->post();
        //echo PRE;print_r($postdata);die;
        $status = $this->Master_model->save_variantqty($postdata);
        if ($status['status'] == true) {
            $this->session->set_flashdata('msg', "$status[msg]");
        } else {
            $this->session->set_flashdata('err_msg', "$status[msg]");
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function addimage()
    {
        $id = $this->uri->segment('4');
        $data['product_id'] = $id;
        $data['datatable']=true;
        $data['title'] = "Add Image";
        $data['productdetaillist'] =$this->Master_model->getall_product_detail(array('md5(prod_id)'=>md5($id),'status'=>'1'),'all');
        $imagelist = $this->db->get_where('productimage', array('prod_id' => $id, 'status' => '1'))->row_array();
        $data['imagelist']=json_decode($imagelist['image']);
        $data['prod_id']=$id;
        $data['prod_imgid']=$imagelist['id'];
        // echo PRE;print_r(  $data['imagelist']);die;
        $this->template->load('adminpanel/product/', 'addimage', $data);
    } 
    public function editimage()
    {
        $id = $this->uri->segment('4');
        // print_r($id);die;
        $data['img_position'] = $this->uri->segment('5');
        $data['product_id'] = $this->uri->segment('6');
        $data['title'] = "Edit Image";
        $imagedetail= $this->db->get_where('productimage', array('id' => $id, 'status' => '1'))->row_array();
        // print_r($imagedetail);die;
        $pid=$imagedetail['prod_id'];
        $data['productdetaillist'] =$this->Master_model->getall_product_detail(array('md5(prod_id)'=>md5($pid),'status'=>'1'),'all');
        $data['imagedetail']=$imagedetail;
        //echo PRE;print_r($data);die;
        $this->template->load('adminpanel/product/', 'editimage', $data);
    }
    
    public function saveimage()
    {
        $data=array();
        $data = $this->input->post();
        // print_r($data);die;
        // Array ( [prod_imgid] => 33
        //  [prod_id] => 28 
        //  [added_on] => 2023-02-23 10:02:53 [saveimage] => Save Image )
        unset($data['saveimage']);
        $imgs=$this->db->get_where('productimage',array('id'=>$data['prod_imgid']))->row_array();
   $data['image']=json_decode($imgs['image']);
   $count=count( $data['image']);



        
    
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/product';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            // print_r($path['path']);die;
            if ($path['path'] != '') {
                $data['image'][] = $path['path'];
            }
        }

        $dataa['image']=json_encode($data['image']);

        $this->db->where('id',$data['prod_imgid']);
       $insertimg= $this->db->update('productimage',$dataa);
        // $insertimg = $this->db->insert("productimage", $dataa);
        if ($insertimg) {
            $this->session->set_flashdata('msg', "Image Added Successfully !!");
        } else {
            $this->session->set_flashdata('err_msg', "Image Not Added !!");
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function updateimage()
    {

        $data = $this->input->post();
        // Array ( [id] => 33 [img_position] => 1 [prod_id] => 28 [saveimage] => Save Changes )
        // print_r($data);die;
        $id=$data['id'];
        unset($data['saveimage'],$data['id']);
        $imgs=$this->db->get_where('productimage',array('id'=>$id))->row_array();
                // print_r($imgs['image']);die;
        $images=json_decode($imgs['image']);
        $count=count($images);
        // print_r($_FILES['image']['name']);die;


        //echo PRE;print_r($data);die;
        if (!empty($_FILES['image']['name'])) {
            $upload_path = './assets/images/admin/product';
            $allowed_types = 'gif|jpg|jpeg|png';
            $path = upload_file("image", $upload_path, $allowed_types, time());
            if ($path['path'] != '') {
                // $data['image'][] = $path['path'];
                // print_r($data['image']);die;
                $m=0;
                for($m=0;$m < $count;$m++){
                    $pos = $data['img_position']-1;
                    // print_r($pos);die;
                    
                    if((int)$m == $pos){
                        $data['image'][] = $path['path'];
                    }else{
                        $data['image'][]=$images[$m];
                    }
                }
                
            }
        }
        $data2['image']=json_encode($data['image']);
        $data3['path']=json_encode($data['image']);
        // print_r($data2);die;


        $updateimg = $this->db->update("productimage",$data2,array('id'=>$id));
        $updateimg2 = $this->db->update("product",$data3,array('id'=>$data['prod_id']));
        if ($updateimg) {
            $this->session->set_flashdata('msg', "Image Update Successfully !!");
            redirect('admin/product/addimage/'.$data['prod_id']);
        } else {
            $this->session->set_flashdata('err_msg', "Image Not Update !!");
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function deleteimage()
    {

        // $data = $this->input->post();
        $data['id'] = $this->uri->segment('4');
        $data['img_position'] = $this->uri->segment('5');
        $data['prod_id'] = $this->uri->segment('6');
        // Array ( [id] => 33 [img_position] => 1 [prod_id] => 28 [saveimage] => Save Changes )
        // print_r($data);die;
        $id=$data['id'];
        unset($data['id']);
        $imgs=$this->db->get_where('productimage',array('id'=>$id))->row_array();
                // print_r($imgs['image']);die;
        $images=json_decode($imgs['image']);
        $count=count($images);
        // print_r($_FILES['image']['name']);die;


        //echo PRE;print_r($data);die;
  
                $m=0;
                for($m=0;$m < $count;$m++){
                    $pos = $data['img_position']-1;
                    // print_r($pos);die;
                    
                    if((int)$m == $pos){
                     
                    }else{
                        $data['image'][]=$images[$m];
                    }
                }
                
     
        $data2['image']=json_encode($data['image']);
        $data3['path']=json_encode($data['image']);
        // print_r($data2);die;


        $updateimg = $this->db->update("productimage",$data2,array('id'=>$id));
        $updateimg2 = $this->db->update("product",$data3,array('id'=>$data['prod_id']));
        if ($updateimg) {
            $this->session->set_flashdata('msg', "Image Deleted Successfully !!");
            redirect('admin/product/addimage/'.$data['prod_id']);
        } else {
            $this->session->set_flashdata('err_msg', "Image Not Deleted !!");
        }
        redirect($_SERVER['HTTP_REFERER']);
    }


    public function adddeliverydetail(){
        $data['title']= 'Add Delivery Detail';
        $data['select2'] =true;
        $data['datatable'] =true;
         $productoption=array();
         $productoption['']='-- Select Product --';
        $productdata= $this->Master_model->getall_productdata1(array('t1.status' => '1', 't3.status' => '1'), 'all', '', array('id'));
        foreach($productdata as $pdata){
            $productoption[$pdata['id']]=$pdata['product_name'];
        }
        $data['productoption']=$productoption;
        $productdistrict =array();
        $productdistrict['']='-- Select Product District --';
        $data['productdistrict']=$productdistrict;
        $data['detaillist']=$this->Master_model->get_deliverydetail(array('t1.status'=>'1'),'all');
        $this->template->load('adminpanel/product/','adddeliverydetail',$data);
    }
    
    public function savedeliverydetail(){
      $data=$this->input->post();
      unset($data['save_deliverydetail']);
      $status=$this->db->insert('deliverydetail',$data);
      if($status){
        $this->session->set_flashdata('msg', "Saved !!");
         
      }else{
          $this->session->set_flashdata('err_msg', "Not Save !!");
      }
      redirect('admin/product/adddeliverydetail');
      
    }
    public function editdeliverydetail(){
        $id= $this->uri->segment('4');
        $data['title']= 'Edit Delivery Detail';
        $data['detail']=$this->Master_model->get_deliverydetail(array('t1.id'=>$id,'t1.status'=>'1'),'single');
        $this->template->load('adminpanel/product/','editdeliverydetail',$data);
    }
    public function updatedeliverydetail(){
        $data=$this->input->post();
        $id=$data['detail_id'];
        unset($data['save_deliverydetail'],$data['detail_id']);
        $status=$this->db->update('deliverydetail',$data,array('id'=>$id));
        if($status){
          $this->session->set_flashdata('msg', "Updated !!");
        }else{
            $this->session->set_flashdata('err_msg', "Not Update !!");
        }
        redirect('admin/product/adddeliverydetail');
      }
      public function ajax_getattribute(){
        $cat_id = $this->input->post('catid');
        $attributelist = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.cat_id'=>$cat_id),'all');
        $attr_option = "<option value=' '>-- Select Attribute --</option>";
        if(!empty($attributelist)){
            foreach($attributelist as $attribute){
                $attr_option .="<option value='$attribute[id]'>$attribute[name]</option>";
            }
        }
        echo $attr_option;
    }
    public function ajax_getpricetable(){
        $attribute_value = $this->input->post('attribute_value');
        if(!empty($attribute_value)){
            if(count($attribute_value) == 1){
                $result = $attribute_value[0];
            }else{
                $result = $this->Master_model->generate_combinations1($attribute_value); 
            }            
        }else{
            $result = array();
        }        
        $data['price_attribute'] =  $result;        
        $this->load->view('adminpanel/product/price_table',$data); 
    }
    public function attrvalueprice(){
        $pid =$this->input->post('pid');
        $attr_value =$this->input->post('attr_value');	
        if(!empty($attr_value)){
            $count = count($attr_value);
            if($count == 1){			
                $attrval = json_encode(current($attr_value));
            }else{
                $attrval  = json_encode($attr_value);
            }
        }
          $productdetail =$this->Website_model->getall_product_detail(array('status'=>'1','prod_id'=>$pid,'attr_value'=>$attrval),'single');
            //print_r($productdetail); 
          $datadata['attr_price']= round($productdetail['attr_price']);
          $datadata['attr_discount'] = round($productdetail['attr_discount']);
          $datadata['attr_offerprice'] = round($productdetail['attr_offerprice']);
          echo json_encode($datadata);
         }
         public function barcode(){
            $data['title'] = 'Product Barcodes';
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['datatable'] = true;
            $data['select2']=true;
            $userid = $this->session->user;
            $data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
            $shop_id = $data['shopdetails']['id'];
            $productlist = $this->Master_model->get_productdata(array('status'=>'1','shop_id'=>$shop_id),'all');
           // echo PRE;print_r($productlist);die;
            $prodoption = array();
            $prodoption[''] = '-- Select Product --';
            if (!empty($productlist)) {
                foreach ($productlist as $list) {
                    $prodoption[$list['id']] = $list['product_name'];
                }
            }
            $data['prodoption'] = $prodoption;
            $data['barcodelist']=$this->db->select('t1.*,t2.product_name')->from('product_detail as t1')->join('product as t2','t1.prod_id=t2.id')->where(array('t1.status'=>'1','t1.status'=>'1','t2.shop_id'=>$shop_id))->order_by('t2.id','desc')->group_by('t1.barcode')->get()->result_array();
        // echo PRE;print_r($data);die;
            $this->template->load('adminpanel/product/','barcode', $data); 
         }
         public function editbarcode(){
            $data['title'] = 'Edit Barcode';
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['datatable'] = true;
            $data['select2']=true;
            $id=$this->uri->segment('4');
            $userid = $this->session->user;
            $data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
            $shop_id = $data['shopdetails']['id'];
            $productlist = $this->Master_model->get_productdata(array('status'=>'1','shop_id'=>$shop_id),'all');
           // echo PRE;print_r($productlist);die;
            $prodoption = array();
            $prodoption[''] = '-- Select Product --';
            if (!empty($productlist)) {
                foreach ($productlist as $list) {
                    $prodoption[$list['id']] = $list['product_name'];
                }
            }
            $data['prodoption'] = $prodoption;
            $data['barcode']=$this->Master_model->getall_barcodelist(array('t1.id'=>$id,'t1.shop_id'=>$shop_id,'t1.status'=>'1'),'single');
            $data['barcodelist']=$this->Master_model->getall_barcodelist(array('t1.shop_id'=>$shop_id,'t1.status'=>'1'),'all');
            //echo PRE;print_r($data);die;
            $this->template->load('adminpanel/product/','editbarcode', $data); 
         }
         public function savebarcode(){
             $data=$this->input->post();
             $data['added_on']=date('Y-m-d H:i:s');
             unset($data['save_barcode']);
             if ($data['generate_barcode']==true) {
                $this->load->library('zend');
                $this->zend->load('Zend/Barcode');
                //generate barcode
                $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $data['barcode'], 'barHeight' => 20, 'drawText' =>false, 'factor' => 2), array())->draw();
                $imagename = 'assets/images/admin/barcodes/' . $data['barcode'] . '.png';
                $sts = imagepng($imageResource, $imagename);
                if ($sts == 1) {
                    $data['image'] = $imagename;
                }
            }
             $status=$this->Master_model->save_barcode($data);
             if($status==true){
                 $this->session->set_flashdata('msg','Barcode Added Successfully !!');
             }else{
                $this->session->set_flashdata('err_msg','Barcode Not Added !!');
             }
             redirect('admin/product/barcode');
         }
         public function updatebarcode(){
            $data=$this->input->post();
            $id=$data['barcode_id'];
            unset($data['update_barcode'],$data['barcode_id'],$data['shop_id']);
            //echo PRE;print_r($data);die;
            if ($data['generate_barcode']==true) {
                $this->load->library('zend');
                $this->zend->load('Zend/Barcode');
                //generate barcode
                $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $data['barcode'], 'barHeight' => 20, 'drawText' =>false, 'factor' => 2), array())->draw();
                $imagename = 'assets/images/admin/barcodes/' . $data['barcode'] . '.png';
                $sts = imagepng($imageResource, $imagename);
                if ($sts == 1) {
                    $data['image'] = $imagename;
                }
            }
            $status=$this->db->update('barcode',$data,array('id'=>$id));
            if($status==true){
                $this->session->set_flashdata('msg','Barcode Update Successfully !!');
            }else{
               $this->session->set_flashdata('err_msg','Barcode Not Update !!');
            }
            redirect('admin/product/barcode');
        }
        public function printbarcode(){
            $data['title'] = 'Barcode Printout';
            $data['breadcrumb'] = array('admin/' => 'Dashboard');
            $data['barcode_id']=$this->input->post('barcode_id');
            $data['printqty']=$this->input->post('printqty');
            $userid = $this->session->user;
            $data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
            $shop_id = $data['shopdetails']['id'];
            $data['barcodedata']=$this->db->select('t1.*,t2.product_name')->from('product_detail as t1')->join('product as t2','t1.prod_id=t2.id')->where(array('t1.id'=>$data['barcode_id'],'t1.status'=>'1','t2.status'=>'1'))->get()->row_array();
            // echo PRE;print_r($data);die;
            $this->load->view('adminpanel/product/printbarcode', $data);
               
        }
        public function ajax_checkbarcode(){
            $barcode=$this->input->post('barcode');
            $check=$this->db->get_where('product_detail',array('barcode'=>$barcode))->num_rows();
            if($check >0){
                echo true;
            }else{
                echo false;
            }

        }
        public function ajax_removeimage(){
            $img=$this->input->post('img');
            $id=$this->input->post('id');
            $productdata = $this->Master_model->getall_productdata(array('t1.id' => $id), 'single', '', '', '');
            $path=json_decode($productdata['path'],true);
            foreach($path as $key=>$p){
                if($img==$p){
                    unset($path[$key]);
                }
            }
            $sql=$this->db->update('product',array('path'=>json_encode($path)),array('id'=>$id));
            if($sql){
                echo "1";
            }else{
                echo "0";
            }
        }

        public function productpincode()
    {
        $data['title'] = 'Product Delivered Pincode';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['select2'] = true;
        $data['datatable'] = true;
         $userid = $this->session->user;

        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];

        $data['role'] = $this->session->role;
        $data['pincode'] = $this->db->get_where('productpincode',array('shop_id'=>$shop_id,'role'=>$data['role'],'status'=>1))->result_array();
        
        $this->template->load('adminpanel/product/', 'productpincode', $data);
    }
     public function saveproductpincode(){
        $data = $this->input->post();
        $userid = $this->session->user;

        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];

        $data['role'] = $this->session->role;

        $query= $this->db->insert('productpincode',array('shop_id'=>$shop_id,'role'=>$data['role'],'pincode'=>$data['pincode']));
        if($query == true){
          $this->session->set_flashdata('msg','Save Delivery pincode Succesfully!!');
        }else{
             $this->session->set_flashdata('err_msg','Not Save Succesfully!!');
        }
          redirect('admin/product/productpincode');
      }

        // public function barcode_data(){
        //    $data=$this->input->post();
        //    $userid = $this->session->user;
        //    $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        //    $shop_id = $shopdetails['id'];
        //    //echo PRE;print_r($data);die;
        // }
}
