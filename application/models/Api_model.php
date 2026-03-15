<?php
class Api_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->db->db_debug = false;
    }

    public function validatesignup($data)
    {

        $mobileno = $data['mobileno'];
        $name = $data['name'];
        $email = $data['email'];
        $password = $data['password'];
        // $con_password = $data['con_password'];


        $date = date('Y-m-d H:i:s');
        $refcode = random_string('alnum', 8);
        $return = array();
        $otp = random_string('numeric', 6);
        $insertdata = array(
            'name' => $name, 'email' => $email, 'mobile_no' => $mobileno, 'image_path' => '/assets/images/blank.png',
            'created_on' => $date, 'status' => 2
        );



        $updata1['status'] = 1;
        $this->db->where(array('status >=' => 1, 'status <=' => 2, 'mobile_no' => $mobileno));
        $this->db->update('customer_detail', $updata1);


        $updata2['status'] = 1;
        $this->db->where(array('status >=' => 1, 'status <=' => 2, 'username' => $email));
        $this->db->update('customer_login', $updata2);



        $arr = array();
        $insertstatus = $this->db->insert('customer_detail', $insertdata);



        if ($insertstatus == true) {
            $insertid = $this->db->insert_id();
            $salt = random_string('alnum', 6);
            $hash_password = md5($password . SITE_SALT . $salt);
            $logininsertdata = array(
                'detail_id' => $insertid, 'username' => $email, 'password' => $hash_password,
                'salt' => $salt, 'vp' => $password, 'status' => 3, 'otp' => $otp, 'otp_created' => date('Y-m-d H:i:s')
            );
            $loginstatus = $this->db->insert('customer_login', $logininsertdata);
            $last_inseret_id = $this->db->insert_id();
            $updata['token'] = md5($last_inseret_id . '.' . time() . '.' . $data['email']);
            $update = $this->db->update('customer_login', $updata, array('username' => $email, 'status' => 3, 'vp' => $password));
            // $insertdata2 = array(
            //     'address' => $data['address'], 'state' => $data['state'], 'district' => $data['district'], 'pincode' =>  $data['pincode'],
            //     'added_on' => $date, 'primary_add' => 1, 'cust_id' => $last_inseret_id
            // );
            // $insertstatus2 = $this->db->insert('customer_address', $insertdata2);


            if ($loginstatus == true) {
                $arr['status'] = true;
                // $arr['otp'] = $otp;
                $arr['msg'] = "Register Successfully!";
            } else {
                $arr['msg'] = $this->db->error();
                $arr['status'] = false;
                // $arr['otp'] = "";
            }
        } else {
            $arr['msg'] = $this->db->error();
            $arr['status'] = false;
            // $arr['otp'] = "";
        }
        return $arr;
    }

    public function verifyotp($data)
    {
        $mobile = $data['mobile'];
        $otp = $data['otp'];
        $where = array('t1.username' => $mobile, 't1.status >=' => 2, 't1.status <=' => 3);

        $result = $this->userlogindetail($where);
        if ($result == true) {
            if (time() - strtotime($result['otp_created']) < 120) {
                if ($otp == $result['otp']) {
                    $token = md5($result['cust_id'] . '.' . time() . '.' . $result['name']);
                    $arr['name'] = $result['name'];
                    $arr['email'] = $result['email'];
                    $arr['image_path'] = $result['image_path'];
                    $arr['mobile_no'] = $result['mobile_no'];
                    $arr['address'] = $result['address'];
                    $arr['state_id'] = $result['state_id'];
                    $arr['state_name'] = $result['state_name'];
                    $arr['district_id'] = $result['district_id'];
                    $arr['district_name'] = $result['district_name'];
                    $arr['pincode'] = $result['pincode'];
                    if (empty($result['token'])) {
                        $arr['token'] = $token;
                    } else {
                        $arr['token'] = $result['token'];
                    }
                    if (empty($result['token'])) {
                        $updata['token'] = $token;
                        $this->db->where('id', $result['cust_id']);
                        $this->db->update('customer_login', $updata);
                    }
                    if (!empty($data['firebase_token'])) {
                        $updataf['firebase_token'] = $data['firebase_token'];
                    }
                    $updataf['status'] = 3;
                    $this->db->where('id', $result['cust_id']);
                    $this->db->update('customer_login', $updataf);

                    $updataf['status'] = 3;
                    $this->db->where('id', $result['detail_id']);
                    $this->db->update('customer_detail', $updataf);

                    return $arr;
                } else {
                    return "Invalid OTP";
                }
            } else {
                return "OTP Expired!";
            }
        } else {
            return "Something went wrong!";
        }
    }

    public function userlogindetail($where)
    {
        $this->db->select('t1.id as cust_id,t1.detail_id,t1.otp,t1.otp_created,t1.token,t1.detail_id,t2.name,t2.email,t2.mobile_no,t2.image_path,t2.block_status,t1.status,t3.address,t4.id as state_id,t4.name as state_name,t5.id as district_id,t5.name as district_name,t3.pincode');
        $this->db->from('customer_login as t1');
        $this->db->join('customer_detail as t2', 't1.detail_id = t2.id', 'left');
        $this->db->join('customer_address as t3', 't1.id = t3.cust_id', 'left');
        $this->db->join('area as t4', 't4.id = t3.state', 'left');
        $this->db->join('area as t5', 't5.id = t3.district', 'left');

        $this->db->where($where);
        $qry = $this->db->get();
        $result = $qry->row_array();
        return $result;
    }

    public function validatelogin($data)
    {
        $username = $data['username'];
        $password = $data['password'];
        $return = array();
        $query = $this->db->get_where('customer_login', array('username' => $username, 'status' => '3'));

        if ($query->num_rows() > 0) {
            if ($query->num_rows() == 1) {
                $logindata = $query->row_array();
                $hashpassword = md5($password . SITE_SALT . $logindata['salt']);
                if ($hashpassword == $logindata['password']) {
                    $updata['token'] = md5($logindata['id'] . '.' . time() . '.' . $logindata['username']);
                    $updata['firebase_token'] = $data['firebase_token'];
                    $where = array('t1.username' => $username, 't1.status' => 3, 't1.vp' => $password);
                    if (empty($logindata['token'])) {
                        $update = $this->db->update('customer_login', $updata, array('username' => $username, 'status' => 3, 'vp' => $password));
                    }
                    // print_r($this->db->last_query()); die;
                    $detail = $this->userlogindetail($where);
                    $arr['name'] = $detail['name'];
                    $arr['email'] = $detail['email'];
                    // $arr['image_path'] = $detail['image_path'];
                    $arr['mobile_no'] = $detail['mobile_no'];
                    // $arr['address'] = $detail['address'];
                    // $arr['state_id'] = $detail['state_id'];
                    // $arr['state_name'] = $detail['state_name'];
                    // $arr['district_id'] = $detail['district_id'];
                    // $arr['district_name'] = $detail['district_name'];
                    // $arr['pincode'] = $detail['pincode'];
                    $arr['token'] = $detail['token'];
                    return $arr;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function update_token($updata, $id)
    {
        $this->db->where(array('id' => $id));
        $this->db->update('customer_login', $updata);
    }

    public function generateotp($data)
    {
        $updata['otp'] = random_string('numeric', 6);
        $updata['otp_created'] = date('Y-m-d H:i:s');
        $this->db->where(array('status' => 3, 'username' => $data['mobile']));
        $uqry = $this->db->update('customer_login', $updata);
        // echo $this->db->last_query();die;
        $arr = array();
        if ($uqry == true) {
            $arr['status'] = true;
            $arr['otp'] = $updata['otp'];
            $arr['msg'] = "Otp sent to Registered Mobile!";
        } else {
            $arr['status'] = false;
            $arr['otp'] = "";
            $arr['msg'] = "Something went wrong!";
        }
        return $arr;
    }

    public function getallcat()
    {
        $this->db->select('id,name,image_path');
        $this->db->from('category');
        $this->db->where(array('status' => 1));
        $qry = $this->db->get();
        $Result = $qry->result_array();
        foreach ($Result as $key => $res) {
            $this->db->select('id,name,image_path');
            $this->db->from('subcategory');
            $this->db->where(array('status' => 1, 'cat_id' => $res['id']));
            $qry2 = $this->db->get();
            $res2 = $qry2->result_array();
            $Result[$key]['subcategory'] = $res2;
        }
        return $Result;
    }

    public function getallsubcat($cat_id)
    {
        $this->db->select('t1.*');
        $this->db->from('subcategory as t1');
        // $this->db->join('lowcategory as t2', 't1.id=t2.subcat_id', 'left');
        $this->db->where(array('t1.status' => 1, 't1.cat_id' => $cat_id));

        $qry = $this->db->get();
        // echo $this->db->last_query();die;
        $Result = $qry->result_array();
        return $Result;
    }

    public function getalllowcat($low_id)
    {
        $this->db->select('t1.*');
        $this->db->from('lowcategory as t1');
        // $this->db->join('lowcategory as t2', 't1.id=t2.subcat_id', 'left');
        $this->db->where(array('t1.status' => 1, 't1.subcat_id' => $low_id));

        $qry = $this->db->get();
        // echo $this->db->last_query();die;
        $Result = $qry->result_array();
        return $Result;
    }

    public function product_sort($filterpoint)
    {
        // $catid = $filterpoint['cat_id'];
        $subid =  $filterpoint['cat_id'];
        $lowid =  $filterpoint['subcat_id'];
        // $shop_id = $filterpoint['shop_id'];
        // print_r($filterpoint);die;
        // $shop_data = $this->session->shop_session;
        // $sess_shop_id = $shop_data['id'];
        // $returnproduct = array();

        // if (!empty($filterpoint['prod_order']) && $filterpoint['prod_order'] == 'low_to_high') {
        // 		$allproductsdata = $this->Master_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $catid,'t1.subcat_id' => $subid,'t1.lowcat_id' => $lowid), 'all', '', array('t2.attr_offerprice', 'asc'));


        // } elseif (!empty($filterpoint['prod_order']) && $filterpoint['prod_order'] == 'high_to_low') {
        // 		$allproductsdata = $this->Master_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $catid,'t1.subcat_id' => $subid,'t1.lowcat_id' => $lowid, 't5.status'=>'1'), 'all', '', array('t2.attr_offerprice', 'desc'), array('t1.id'));
        // } elseif (!empty($filterpoint['prod_order']) && $filterpoint['prod_order'] == 'alphabetical') {

        $allproductsdata = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $subid, 't1.subcat_id' => $lowid, 't5.status' => '1'), 'all', '', array('t1.product_name', 'asc'), "");
        //  array('t1.id')
        // } else {
        // 		$allproductsdata = $this->Master_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $catid,'t1.subcat_id' => $subid,'t1.lowcat_id' => $lowid, 't3.status'=>'1'), 'all', '', '', array('t1.id'));
        // }


        $returnproduct = $allproductsdata;





        return $returnproduct;
    }


    public function alllowcat_product($filterpoint)
    {
        $catid =  $filterpoint['cat_id'];
        $subid =  $filterpoint['subcat_id'];
        $lowid = $filterpoint['lowcat_id'];
        $allproductsdata = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $catid, 't1.subcat_id' => $subid, 't1.lowcat_id' => $lowid, 't5.status' => '1'), 'all', '', array('t1.product_name', 'asc'), "");
        $returnproduct = $allproductsdata;
        return $returnproduct;
    }


    public function allproduct_list()
    {
        $allproductsdata = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1'), 'all', '', array('t1.product_name', 'asc'), "");
        $returnproduct = $allproductsdata;
        return $returnproduct;
    }

    public function getall_productdata($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by, $limit = '', $like = array())
    {
        // print_r($group_by);die;

        // $this->db->select('t1.*,t2.attr_value as attrval,
        // t2.attr_price as mrp,
        // t2.attr_offerprice as
        //  online_price,t2.attr_discount,
        //  t2.attr_stock_qty,
        //  t4.name as subcatname,
        //  t5.name as lowcatname,
        //  t6.mrp ,t6.batch_no ,
        //  t6.rv,t6.profit,
        //  t6.pv,t6.online_price as online_price,
        //  t6.shop_id as stock_shop,
        //  t6.made_on as stock_entry,
        //  t6.gstrate as stock_gst,
        //  t6.tax,t6.quant as stock_qty,
        //  t7.name as shop_name'); 


        //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');

        $this->db->select('t1.*,t2.attr_value as attrval,t2.attr_price as mrp,t2.attr_offerprice as online_price,t2.attr_discount,t2.attr_stock_qty,t4.name as subcatname,t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name'); //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('product as t1');
        // $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        // $this->db->join('category as t3', 't1.cat_id = t3.id');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value ');
        // $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value AND t6.quant!=0');
        $this->db->join('shopdetail as t7', 't1.shop_id = t7.id');
        if (!empty($like)) {
            $this->db->like($like);
        }
        $this->db->where($where);
        $this->db->group_by("t1.id");
        // if (!empty($group_by)) {
        //     $this->db->group_by($group_by);
        // }
        if (!empty($order_by)) {
            $this->db->order_by("$order_by[0]", "$order_by[1]");
        }
        if (!empty($limit)) {
            $this->db->limit($limit);
        }

        $query = $this->db->get();
        // echo $this->db->last_query();die;


        $prod_dataa = $query->result_array();

        $m = 0;
        foreach ($prod_dataa as $key => $prod_data) {
            $attridarray = json_decode($prod_data['attr_id'], true);
            $attrvaluearray = json_decode($prod_data['attr_value'], true);
            $attribute_name = array();
            if (!empty($attridarray)) {
                foreach ($attridarray as $key => $attrid) {
                    unset($attributename);
                    $attrid_data = $this->getall_attr_idb(array('id' => $attrid, 'status' => '1'), 'single');
                    // print_r($attrid_data); die;
                    $attributevalue_name = array();
                    if (!empty($attrvaluearray)) {
                        //  print_r($attrvaluearray); die;
                        //  print_r('jbvhjhjjk');
                        foreach ($attrvaluearray[0] as $attrvalue) {
                            // print_r($attrvalue);die;
                            foreach ($attrvalue as $value) {
                                $m++;
                                if ($m == 1) {
                                    $attrvalue_data = $this->getall_attributevalueb(array('id' => $value, 'attr_id' => $attrid_data['id'], 'status' => '1'), 'single');
                                    // print_r($this->db->last_query()); die;
                                    if (!empty($attrvalue_data)) {
                                        // echo PRE;
                                        // print_r($attrvalue_data); die;
                                        // if($m == 1){
                                        $prod_data['attr_valuefinal'] = $attrvalue_data['id']; /// attr_value_id
                                        $prod_data['attr_value_namefinal'] = $attrvalue_data['name'];
                                        $prod_data['attr_idfinal'] = $attrvalue_data['attr_id'];

                                        // $attributename[] = $attrvalue_data;

                                        $resst = $this->db->get_where('productimage', array('status' => 1, 'prod_id' => $prod_data['id']))->row_array();

                                        // echo $this->db->last_query();die;
                                        $arr = json_decode($resst['image']);
                                        $s = 0;
                                        foreach ($arr as $vl) {
                                            if ($s == 0) {

                                                $newarr = array($vl);
                                                unset($prod_data['path']);
                                                $prod_data['path'] = json_encode($newarr);
                                            }
                                            $s++;
                                        }
                                        unset($resst);
                                    }
                                }
                            }
                            $m = 0;
                        }
                        // $m[] = $attrid_data;
                    }
                }
            }
            //   print_r($prod_data);die;

            $finaldata[] = $prod_data;
        }
        // print_r($finaldata);die;


        return  $finaldata;
    }


    public function getall_productdatacart($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by, $limit = '', $like = array())
    {

        $this->db->select('t8.id as cartid,t8.*,t1.*,t2.attr_value as attrval,t2.attr_price as mrp,t2.attr_offerprice as online_price,t2.attr_discount,t2.attr_stock_qty,t4.name as subcatname,t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name'); //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('cart as t8');
        $this->db->from('product as t1', 't8.pid=t1.id', 'left');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1 ');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value');
        // $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value AND t6.quant!=0');
        $this->db->join('shopdetail as t7', 't1.shop_id = t7.id');

        if (!empty($like)) {
            $this->db->like($like);
        }
        $this->db->where($where);
        $this->db->group_by("t1.id");
        if (!empty($order_by)) {
            $this->db->order_by("$order_by[0]", "$order_by[1]");
        }
        if (!empty($limit)) {
            $this->db->limit($limit);
        }

        $query = $this->db->get();



        $prod_dataa = $query->result_array();
        // echo $this->db->last_query();die;
        $m = 0;
        foreach ($prod_dataa as $key => $prod_data) {
            $attridarray = json_decode($prod_data['attr_id'], true);
            $attrvaluearray = json_decode($prod_data['attr_value'], true);
            $attribute_name = array();
            if (!empty($attridarray)) {
                foreach ($attridarray as $key => $attrid) {
                    unset($attributename);
                    $attrid_data = $this->getall_attr_idb(array('id' => $attrid, 'status' => '1'), 'single');
                    $attributevalue_name = array();
                    if (!empty($attrvaluearray)) {
                        //  print_r($attrvaluearray);
                        foreach ($attrvaluearray as $attrvalue) {
                            // print_r($attrvalue);die;
                            foreach ($attrvalue as $value) {
                                $m++;
                                if ($m == 1) {
                                    $attrvalue_data = $this->getall_attributevalueb(array('id' => $value, 'attr_id' => $attrid_data['id'], 'status' => '1'), 'single');
                                    if (!empty($attrvalue_data)) {
                                        // echo PRE;
                                        // print_r($attrvalue_data);
                                        // if($m == 1){
                                        $prod_data['attr_valuefinal'] = $attrvalue_data['id']; /// attr_value_id
                                        $prod_data['attr_value_namefinal'] = $attrvalue_data['name'];
                                        $prod_data['attr_idfinal'] = $attrvalue_data['attr_id'];

                                        // $attributename[] = $attrvalue_data;
                                    }
                                }
                            }
                            $m = 0;
                        }
                        // $m[] = $attrid_data;
                    }
                }
            }

            $finaldata[] = $prod_data;
        }
        return  $finaldata;
    }

    public function  getattr_name($array)
    {
        // print_r($array);die;
        if (!empty($array)) {
            $name_array = array();
            foreach ($array as $arr) {
                $attrvalue_data = $this->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
                $name_array[] = $attrvalue_data['name'];
            }
            return $name_array;
        }
    }
    public function getall_attributevalue($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('attributevalue', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function dashboard_prods($shop_id)
    {
        $this->db->select('id,name,image_path');
        $this->db->from('subcategory');
        $this->db->where(array('status' => 1));
        $qry = $this->db->get();
        $Result = $qry->result_array();
        // return $Result;
        $arr = array();
        foreach ($Result as $val) {
            $products = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.subcat_id' => $val['id'], 't5.status' => '1', 't1.shop_id' => 1), 'all', '', array(), "");
            // 't1.product_name', 'asc' 2  
            if (empty($products) || $products == "") {
                $products = array();
            }
            $arr[] = array('cat_id' => $val['id'], 'cat_name' => $val['name'], 'products' => $products);
        }
        return $arr;
    }

    //    public function franchiseall_prods(){
    //     $products = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.subcat_id' => $val['id'], 't5.status'=>'1','t1.shop_id'=>1), 'all', '', array(),"");  

    //    }


    public function shopcatwise_prods($data)
    {
        if (!empty($data['cat_id'])) {
            $where = array('t1.status' => '1', 't1.publish_status' => '1', 't1.subcat_id' => $data['cat_id'], 't5.status' => '1', 't1.shop_id ' => $data['shop_id']);
        } else {
            $where = array('t1.status' => '1', 't1.publish_status' => '1', 't5.status' => '1', 't1.shop_id ' => $data['shop_id']);
        }
        $products = $this->Api_model->getall_productdata($where, 'all', '', array(), "");
        // 't1.product_name', 'asc' 2  
        if (empty($products) || $products == "") {
            $products = array();
        }

        return $products;
    }


    public function catall_prods($data)
    {
        $cat_id = $data['cat_id'];
        // $shop_id = $data['shop_id'];
        $products = $this->Api_model->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $cat_id, 't5.status' => '1', 't2.attr_primary' => 1), 'all', 't1.id', array('t1.product_name', 'asc'), "");
        // print_r($products);die;
        if ($products == true || !empty($products)) {
            return $products;
        } else {
            return false;
        }
    }

    public function activeshoplist()
    {
        $this->db->select('id,name,img');
        $this->db->from('shopdetail');
        $this->db->where(array('block' => 0, 'status' => 1));
        $qry = $this->db->get();
        $result = $qry->result_array();
        return $result;
    }


    public function getall_productdatadetail($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {
        // print_r("hgjdfhjewghfjewf");die;


        $this->db->select('t1.*,t1.attr_id,t1.attr_value,t2.attr_value as attrval,t2.attr_price as mrp,t2.attr_offerprice as online_price,t2.attr_discount,t2.attr_stock_qty,t4.name as subcatname,t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name'); //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        // $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value ');
        $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t6.status=1 ');
        $this->db->join('shopdetail as t7', 't1.shop_id = t7.id');
        if (!empty($like)) {
            $this->db->like($like);
        }
        $this->db->where($where);
        $this->db->group_by("t1.id");

        if (!empty($order_by)) {
            $this->db->order_by("$order_by[0]", "$order_by[1]");
        }
        if (!empty($limit)) {
            $this->db->limit($limit);
        }

        $query = $this->db->get();



        $prod_data = $query->row_array();
        $m = 0;
        if (!empty($prod_data)) {
            $attridarray = json_decode($prod_data['attr_id'], true);
            $attrvaluearray = json_decode($prod_data['attr_value'], true);
            $attribute_name = array();
            if (!empty($attridarray)) {
                foreach ($attridarray as $key => $attrid) {
                    unset($attributename);
                    $attrid_data = $this->getall_attr_idb(array('id' => $attrid, 'status' => '1'), 'single');
                    $attributevalue_name = array();
                    if (!empty($attrvaluearray)) {
                        //  print_r($attrvaluearray);
                        foreach ($attrvaluearray[0] as $attrvalue) {
                            // print_r($attrvalue);die;
                            foreach ($attrvalue as $value) {
                                $m++;
                                if ($m == 1) {
                                    $attrvalue_data = $this->getall_attributevalueb(array('id' => $value, 'attr_id' => $attrid_data['id'], 'status' => '1'), 'single');
                                    if (!empty($attrvalue_data)) {
                                        // echo PRE;
                                        // print_r($attrvalue_data);
                                        // if($m == 1){
                                        $prod_data['attr_valuefinal'] = $attrvalue_data['id']; /// attr_value_id
                                        $prod_data['attr_value_namefinal'] = $attrvalue_data['name'];
                                        $prod_data['attr_idfinal'] = $attrvalue_data['attr_id'];

                                        $resst = $this->db->get_where('productimage', array('status' => 1, 'prod_id' => $prod_data['id']))->row_array();

                                        // echo $this->db->last_query();die;
                                        $arr = json_decode($resst['image']);
                                        $s = 0;
                                        foreach ($arr as $vl) {
                                            if ($s == 0) {

                                                $newarr = array($vl);
                                                unset($prod_data['path']);
                                                $prod_data['path'] = json_encode($newarr);
                                            }
                                            $s++;
                                        }
                                        unset($resst);

                                        // $attributename[] = $attrvalue_data;
                                    }
                                }
                            }
                            $m = 0;
                        }
                        // $m[] = $attrid_data;
                    }
                }
            }
        }

        // if ($type == 'all') {
        //     $return = $prod_data;
        // } else {
        //     if(!empty($prod_data[0])){
        //         $return = $prod_data[0];
        //     }else{
        //         $return = false;
        //     }   
        // }

        return $prod_data;
    }




    public function getall_productdatadetail_temp($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {
        // print_r("hgjdfhjewghfjewf");die;


        $this->db->select('t1.*,t1.attr_id,t1.attr_value,t2.attr_value as attrval,t2.attr_price as mrp,t2.attr_offerprice as online_price,t2.attr_discount,t2.attr_stock_qty,t4.name as subcatname,t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name'); //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        // $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value ');
        $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t6.status=1 ');
        $this->db->join('shopdetail as t7', 't1.shop_id = t7.id');
        if (!empty($like)) {
            $this->db->like($like);
        }
        $this->db->where($where);
        $this->db->group_by("t1.id");

        if (!empty($order_by)) {
            $this->db->order_by("$order_by[0]", "$order_by[1]");
        }
        if (!empty($limit)) {
            $this->db->limit($limit);
        }

        $query = $this->db->get();



        $prod_data = $query->row_array();
        $deliveryfreeon = $this->db->get_where('deliveryamt', array('status' => 1))->row_array();
        $deliverywithinmsg = $this->db->get_where('deliverywithin', array('status' => 1))->row_array();
        $m = 0;
        if (!empty($prod_data)) {
            $attridarray = json_decode($prod_data['attr_id'], true);
            $attrvaluearray = json_decode($prod_data['attr_value'], true);
            $attribute_name = array();
            if (!empty($attridarray)) {
                foreach ($attridarray as $key => $attrid) {
                    unset($attributename);
                    $attrid_data = $this->getall_attr_idb(array('id' => $attrid, 'status' => '1'), 'single');
                    $attributevalue_name = array();
                    if (!empty($attrvaluearray)) {
                        //  print_r($attrvaluearray);
                        foreach ($attrvaluearray[0] as $attrvalue) {
                            // print_r($attrvalue);die;
                            foreach ($attrvalue as $value) {
                                $m++;
                                if ($m == 1) {
                                    $attrvalue_data = $this->getall_attributevalueb(array('id' => $value, 'attr_id' => $attrid_data['id'], 'status' => '1'), 'single');
                                    if (!empty($attrvalue_data)) {
                                        // echo PRE;
                                        // print_r($attrvalue_data);
                                        // if($m == 1){
                                        $prod_data['attr_valuefinal'] = $attrvalue_data['id']; /// attr_value_id
                                        $prod_data['attr_value_namefinal'] = $attrvalue_data['name'];
                                        $prod_data['attr_idfinal'] = $attrvalue_data['attr_id'];
                                        $prod_data['deliveryfreeon'] = $deliveryfreeon['amount'];
                                        $prod_data['deliverywithin'] = $deliverywithinmsg['description'];

                                        $resst = $this->db->get_where('productimage', array('status' => 1, 'prod_id' => $prod_data['id']))->row_array();

                                        // echo $this->db->last_query();die;
                                        $arr = json_decode($resst['image']);
                                        $s = 0;
                                        foreach ($arr as $vl) {
                                            if ($s == 0) {

                                                $newarr = array($vl);
                                                unset($prod_data['path']);
                                                $prod_data['path'] = json_encode($newarr);
                                            }
                                        }
                                        unset($resst);

                                        // $attributename[] = $attrvalue_data;
                                    }
                                }
                            }
                            $m = 0;
                        }
                        // $m[] = $attrid_data;
                    }
                }
            }
        }

        // if ($type == 'all') {
        //     $return = $prod_data;
        // } else {
        //     if(!empty($prod_data[0])){
        //         $return = $prod_data[0];
        //     }else{
        //         $return = false;
        //     }   
        // }

        return $prod_data;
    }

    public function getall_attr_idb($where = array(), $type = 'all')
    {
        $this->db->select('id,cat_id,name');
        $this->db->from('attribute');
        $this->db->where($where);
        $query = $this->db->get();
        $return = $query->row_array();
        return $return;
    }

    public function getall_attributevalueb($where = array(), $type = 'all')
    {
        $this->db->select('id,attr_id,name');
        $this->db->from('attributevalue');
        $this->db->where($where);
        $query = $this->db->get();
        // echo $this->db->last_query();die;
        $return = $query->row_array();
        // print_r($return);die;

        return $return;
    }

    public function getallimagesofselectedprod($prod_id)
    {
        $this->db->select('id,image');
        $this->db->from('productimage');
        $this->db->where(array('status' => 1, 'prod_id' => $prod_id));
        $qry = $this->db->get();
        $result = $qry->result_array();
        // return $result;
        $newarr = array();
        foreach ($result as $val) {
            $arr = json_decode($val['image']);
            foreach ($arr as $vl) {
                $newarr[] = array('img' => $vl);
            }
        }
        return $newarr;
    }
    public function save_tocart($postdata)
    {

        $date = date('Y-m-d H:i:s');
        $insertarray = array(
            'cust_id' => $postdata['cust_id'], 'pid' => $postdata['pid'],
            'qty' => $postdata['qty'], 'attr_id' => $postdata['attr_id'], 'attr_value' => $postdata['attr_value'], 'attr_value_name' => $postdata['attr_value_name'], 'shop_id' => $postdata['shop_id'], 'added_on' => $date
        );
        // print_r($insertarray);die;
        // 'attr_id'=>$postdata['attr_id'],

        $checkquery = $this->db->get_where('cart', array(
            'cust_id' => $postdata['cust_id'], 'attr_id' => $postdata['attr_id'], 'pid' => $postdata['pid'], 'attr_value' => $postdata['attr_value'], 'status' => '1'

        ));
        // 'attr_id'=>$postdata['attr_id'],
        $prevdata = $checkquery->row_array();
        if (!empty($prevdata)) {
            $counted_data = count($prevdata);
        } else {
            $counted_data = 0;
        }
        if ($counted_data == 0) {
            $donestatus = $this->db->insert('cart', $insertarray);
            // echo $this->db->last_query();die;
        } else {
            $update_to = $prevdata['id'];
            $prev_qty = $prevdata['qty'];
            $finalqty = $postdata['qty'] + $prev_qty;
            $donestatus = $this->db->update('cart', array('qty' => $finalqty), array('id' => $update_to));
            // echo $this->db->last_query();die;
        }
        if ($donestatus) {
            return true;
        } else {
            return false;
        }
    }

    public function verify_token($token)
    {
        // sm_customer_login
        // print_r('hii');
        $this->db->select('t1.*,t2.*,t1.id as customer_logid,t2.id as cdetail_id');
        $this->db->from('customer_login as t1');
        $this->db->join('customer_detail as t2', 't1.detail_id=t2.id', 'left');
        $this->db->where(array('token' => $token, 't1.status' => 3));
        $qry = $this->db->get();
        // echo $this->db->last_query();die;
        $array = $qry->row_array();
        return $array;
    }

    public function getall_cartcontentlist($cust_id, $data)
    {
        $cartdata = array();
        $this->db->select('t1.*');
        $this->db->from('cart as t1');
        $this->db->join('product as t2', 't1.pid=t2.id', 'left');
        $this->db->where(array('t1.cust_id' => $cust_id,  't1.status' => '1', 't2.status' => '1'));
        $qry = $this->db->get();
        $cartdb = $qry->result_array();

        // print_r($cartdb); die;
        // $cartdb = $this->db->get_where('cart', array('cust_id' => $cust_id,  'status' => '1'))->result_array();
        // 'shop_id' => $data['shop_id'],
        if (!empty($cartdb)) {
            $m = 0;
            foreach ($cartdb as $key => $cart) {
                $cartdata[$m] = $cart;
                $cart_productdata = $this->Api_model->getall_productdatadetail(array('t1.id' => $cart['pid'], 't1.status' => '1'), 'single', '', array(), array(), '', array(), array());
                // print_r($cart_productdata); die;
                if (!empty($cart_productdata)) {
                    $cartdata[$m]['productdata'] = $cart_productdata;
                    $m++;
                } else {
                }
            }
        }
        return $cartdata;
    }

    public function getall_cartcontentlist2($cust_id, $data)
    {
        // $cartdata = array();
        //     $cartdb = $this->db->get_where('cart', array('cust_id' => $cust_id,'shop_id'=>$data['shop_id'],'status' => '1'))->result_array();
        //        if (!empty($cartdb)) {
        //         $m=0;
        //         foreach ($cartdb as $key => $cart) {
        //             $cartdata[$m] = $cart;
        $cart_productdata = $this->Api_model->getall_productdatacart(array('t8.cust_id' => $cust_id, 't8.shop_id' => $data['shop_id'], 't8.status' => '1'), 'all', '', array(), array(), '', array(), array());
        //         if(!empty($cart_productdata)){
        //             $cartdata[$m]['productdata'] = $cart_productdata;
        //             $m++;
        //         }else{
        //         }
        //     }
        // }
        return $cart_productdata;
    }

    public function update_cart_qty($postdata)
    {
        $cart_id = $postdata['cartid'];
        $qty = $postdata['qty'];
        $update_status = $this->db->update('cart', array('qty' => $qty), array('id' => $cart_id));
        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }
    public function deletecartprod($cart_id)
    {
        $updata['status'] = 0;
        $this->db->where(array('id' => $cart_id));
        $qry = $this->db->update('cart', $updata);
        // echo $this->db->last_query();die;
        if ($qry == true) {
            return true;
        } else {
            return false;
        }
    }

    public function save_placeorder($postdata)
    {
        $return = array();
        $insertproduct = array();
        $insertorder = array();


        // $d_type = 'Delivery';
        // if (isset($postdata['delivery_state'])) {
        //     $state = $postdata['delivery_state'];
        // } else {
        //     $state = "";
        // }
        // if (isset($postdata['delivery_district'])) {
        //     $district = $postdata['delivery_district'];
        // } else {
        //     $district = "";
        // }
        // if (isset($postdata['delivery_pincode'])) {
        //     $pincode = $postdata['delivery_pincode'];
        // } else {
        //     $pincode = "";
        // }
        // if (isset($postdata['delivery_address'])) {
        //     $address = $postdata['delivery_address'];
        // } else {
        //     $address = "";
        // }
        // if (isset($postdata['delivery_mobileno'])) {
        //     $mobileno = $postdata['delivery_mobileno'];
        // } else {
        //     $mobileno = "";
        // }
        // if (isset($postdata['wallet_type'])) {
        //     $wallet = $postdata['wallet_type'];
        // } else {
        //     $wallet = '';
        // }


        // $cust_id = $postdata['cust_id'];
        // if (!empty($postdata['cust_id'])) {
        //     $prevly_added = $this->db->get_where('customer_address', array('cust_id' => $cust_id, 'address' => $address, 'pincode' => $pincode, 'state' => $state, 'district' => $district))->num_rows();
        //     if ($prevly_added == 0) {
        //         $this->db->insert('customer_address', array('cust_id' => $cust_id, 'address' => $address, 'pincode' => $pincode, 'state' => $state, 'district' => $district, 'mobileNo' => $mobileno, 'added_on' => date('Y-m-d H:i:s'), 'status' => '1'));
        //     }
        // }
        // $member_id = 0;
        // $member = 0;
        // $date = date('Y-m-d H:i:s');
        // $deliveryrate = 0;
        // unset($postdata['shop_id']);

        $orderno = 'ORDER-' . random_string('numeric', 8);
        $cust_id = $postdata['cust_id'];
        $vlogin = $this->db->get_where('customer_login', array('id' => $cust_id))->row_array();
        $cust_id2 = $vlogin['detail_id'];
        $date = date('Y-m-d H:i:s');
        $deliveryrate = 0;

        $query = $this->db->get_where('cart', array('cust_id' => $cust_id, 'status' => '1'));
        $cartshop = $query->result_array();

        // $cartshop = $this->Api_model->getall_cartuniqshoplist($cust_id, $postdata['shop_id']);
        // $cartshop = $this->Api_model->getall_cartuniqshoplist($cust_id);
        // $deliveryfreeon = $this->db->get_where('deliveryamt', array('id' => 1))->row_array();
        //   if($subprice >=  $deliveryfreeon['amount']){
        //       $deliveryrate=0;
        //       $tot_delivery=0;	
        //   }

        // print_r($cartshop); die;
        if (!empty($cartshop)) {
            foreach ($cartshop as $key => $cartshopprod) {
                $ordertotal = 0;
                // print_r($cartshopprod); die;
                $shop_id = $cartshopprod['shop_id'];
                $tot_delivery = 0;
                // $cartproduct = $this->Api_model->getall_cartcontentlistshop($cust_id, $shop_id);
                // $cartproduct = $this->getall_productdataonline(array('t1.id' => $cartshopprod['pid'], 't1.status' => '1', 't1.publish_status' => '1'), 'single', '', array(), array(), '', array());
                $cartproduct = $this->Master_model->getall_productdataonline(array('t1.id' => $cartshopprod['pid'], 't1.status' => '1', 't2.attr_value' => '"' . $cartshopprod['attr_value'] . '"','t1.publish_status'=>'1'), 'single','',array(),array(),'',array());
                // print_r($cartproduct); die;
                if (!empty($cartproduct)) {
                    $cartproduct['productdata'] = $cartproduct;
                } else {
                    unset($cartproduct[$key]);
                }
                $ordertotal = 0;
                $subprice = 0;
                $totalmrp = $mrp = 0;
                $tot_delivery = 0;
                // foreach ($cartproduct as $cartprod) {
                    // print_r($cartproduct);
                    $quantity = $cartshopprod['qty'];
                    $price = $cartproduct['productdata']['online_price'];
                    $subprice += $quantity * $price;
                    // print_r($price);
                    $mrp = $cartproduct['productdata']['mrp'];
                    $totalmrp += ($quantity * $mrp);
                    $deliveryrate = $cartproduct['productdata']['delivery_charge'];
                    $tot_delivery =  $tot_delivery + $deliveryrate;
                    $address = $postdata['delivery_address'];
                    $pincode = $postdata['pincode'];
                    $d_type = "instant";
                    $district = '';
                    $state = $postdata['delivery_state'];
                    $mobileno = '';
                // }
                // die;
                // if ($subprice >=  $deliveryfreeon['amount']) {
                //     $deliveryrate = 0;
                //     $tot_delivery = 0;
                // }
                // print_r($subprice); die;
                $orderfinal = $subprice;
                $payment_method = $postdata['payment_method'];
                $time = time();
                $insertorder = array(
                    'cust_id' => $cust_id, 'shop_id' => $shop_id, 'order_no' => $orderno, 'delivery_rate' => $tot_delivery, 'delivery_date' => '', 'delivery_time' => '',
                    'delivery_address' => $address, 'delivery_pincode' => $pincode, 'delivery_type' => $d_type, 'delivery_district' => $district, /*'delivery_zone' =>$pincode,*/
                    'delivery_state' => $state, 'delivery_mobileno' => $mobileno, 'order_total' => $orderfinal, 'delivery_status' => '1',
                    'payment_status' => '0', 'cur_time' => $time, 'added_on' => $date, 'payment_method' => $payment_method
                );

                $order_insertstatus = $this->db->insert('order', $insertorder);
                

                $insert_id = $this->db->insert_id();
                if ($order_insertstatus) {
                    $ins_status = $this->db->insert('order_status', array('order_id' => $insert_id[$key], 'status' => '1', 'added_on' => date('y-m-d H:i:s')));

                    foreach ($cartproduct as $cartprod) {
                        $productdata = $cartprod['productdata'];

                        $quantity = $cartprod['qty'];
                        $price = $productdata['online_price'];

                        $insertproduct = array(
                            'order_id' => $insert_id, 'order_no' => $orderno, 'cat_id' => $productdata['cat_id'], 'attr_id' => $cartprod['attr_id'], 'attr_value' => $cartprod['attr_value'], 'attr_value_name' => $cartprod['attr_value_name'],
                            'pid' => $productdata['id'], 'pcode' => $productdata['pcode'], 'product_name' => $productdata['product_name'],
                            'quantity' => $quantity, 'shop_id' => $shop_id, 'price' => $price, 'added_on' => $date, 'delivery_charge' => $productdata['delivery_charge'], 'mrp' => $productdata['mrp'], 'discount' => $productdata['attr_discount']
                        );

                        $product_insertstatus = $this->db->insert('order_product', $insertproduct);
                        // echo $this->db->last_query();die;
                        // $upd_stock = $this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`-'$quantity' WHERE `prod_id`='$productdata[id]' AND `attr_value`='$cartprod[attr_value]' AND `shop_id`='$productdata[shop_id]' AND `status` = '1'");
                        // $upd_stockdet = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-'$quantity' WHERE `pid`='$productdata[id]' AND `attr_value`='$cartprod[attr_value]' AND `shop_id`='$productdata[shop_id]' AND `status` = '1'");
                        $upd_stock = $this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`-$quantity WHERE `prod_id`='" . $productdata['id'] . "' AND `status` = '1'");
                        $upd_stockdet = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-$quantity WHERE `pid`='" . $productdata['id'] . "'  AND `status` = '1'");
                    }
                }
            }
            // print_r($order_insertstatus); die;
            if ($order_insertstatus) {
                if ($postdata['payment_method'] == 1) {
                    $payment_session = array('added_on' => $date, 'order_id' => $insert_id);
                    $this->session->set_userdata($payment_session);
                    foreach ($insert_id as $insertId) {
                        $this->db->update('order', array('payment_status' => '0'), array('id' => $insertId));
                    }
                    $uupdata['status'] = 0;
                    $this->db->where(array('cust_id' => $cust_id));
                    $this->db->update('cart', $uupdata);
                    //   $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id));
                    // $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id, 'shop_id' => $shop_id));

                    $return['status'] = true;
                    $return['mode'] = 'online';
                    $return['msg'] = "Your Order Placed Successfully";
                    $return['order_id'] = array('order_id' => $insert_id[$key], 'order_no' => $orderno, 'order_total' => $orderfinal);
                } elseif ($postdata['payment_method'] == 2) {
                    foreach ($insert_id as $insertId) {
                        $this->db->update('order', array('payment_status' => '0'), array('id' => $insertId));
                    }
                    $uupdata['status'] = 0;
                    $this->db->where(array('cust_id' => $cust_id));
                    $this->db->update('cart', $uupdata);
                    // $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id));
                    foreach ($insert_id as $insertId) {
                        $data = array('order_id' => $insertId, 'price' => $orderfinal);
                    }
                    // print_r($insert_id); die;
                    $return['status'] = true;
                    $return['mode'] = 'cod';
                    $return['msg'] = "Your Order Placed Successfully !!";
                    $return['order_id'] = array('order_id' => $insert_id, 'order_no' => $orderno, 'order_total' => $orderfinal);
                }
            } else {
                $return['status'] = false;
                $return['msg'] = "Order Not Placed !!";
            }
        } else {
            $return['status'] = false;
            $return['msg'] = "Order Is Empty !!";
        }

        return $return;
    }

    public function getall_productdataonline($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {
        // print_r($where);die;
        //$time1 = microtime(true);
        //t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.base_price,t5.bv,t5.attr_stock_qty as attr_stock_qty, t5.attr_value as price_attrvalue,t5.attr_price as attr_pricevalue,t5.attr_discount,t5.attr_offerprice as attr_offerpricevalue,t5.attr_primary,t5.avail_status,t6.name as shop_name

        // $this->db->select('t1.*,t2.attr_value as attrval,
        // t2.attr_price as mrp,t2.attr_offerprice as online_price,
        // t2.attr_discount,t2.attr_stock_qty,t4.name as subcatname,
        // t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,
        // t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,
        // t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant 
        // as stock_qty,t7.name as shop_name');
        $this->db->select('t1.*,t2.attr_value as attrval,
        t2.attr_price as mrp,t2.attr_offerprice as online_price,
        t2.attr_discount,t2.attr_stock_qty as stock_qty,t4.name as subcatname,
        t5.name as lowcatname,t7.name as shop_name');
        //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        // $this->db->join('category as t3', 't1.cat_id = t3.id');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        // $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value AND t6.quant <= 0');
        $this->db->join('shopdetail as t7', 't1.shop_id = t7.id');

        if (!empty($like)) {
            $this->db->like($like);
        }
        $this->db->where($where);
        if (!empty($group_by)) {
            $this->db->group_by($group_by);
        }
        if (!empty($order_by)) {
            $this->db->order_by("$order_by[0]", "$order_by[1]");
        }

        if (!empty($limit)) {
            $this->db->limit($limit);
        }
        $query = $this->db->get();
        // echo $this->db->last_query();die;       
        $prod_data = $query->result_array();

        if ($type == 'all') {
            $return = $prod_data;
        } else {
            if (!empty($prod_data)) {
                $return = $prod_data;
            } else {
                $return = false;
            }
        }
        // $time2 = microtime(true);
        // echo $diftime = $time2-$time1; 
        return $return;
    }

    public function save_placeorderonselected($postdata)
    {

        $return = array();
        $insertproduct = array();
        $insertorder = array();


        $d_type = 'Delivery';
        if (isset($postdata['delivery_state'])) {
            $state = $postdata['delivery_state'];
        } else {
            $state = "";
        }
        if (isset($postdata['delivery_district'])) {
            $district = $postdata['delivery_district'];
        } else {
            $district = "";
        }
        if (isset($postdata['delivery_pincode'])) {
            $pincode = $postdata['delivery_pincode'];
        } else {
            $pincode = "";
        }
        if (isset($postdata['delivery_address'])) {
            $address = $postdata['delivery_address'];
        } else {
            $address = "";
        }
        if (isset($postdata['delivery_mobileno'])) {
            $mobileno = $postdata['delivery_mobileno'];
        } else {
            $mobileno = "";
        }
        if (isset($postdata['wallet_type'])) {
            $wallet = $postdata['wallet_type'];
        } else {
            $wallet = '';
        }


        $cust_id = $postdata['cust_id'];
        if (!empty($postdata['cust_id'])) {
            $prevly_added = $this->db->get_where('customer_address', array('cust_id' => $cust_id, 'address' => $address, 'pincode' => $pincode, 'state' => $state, 'district' => $district))->num_rows();
            if ($prevly_added == 0) {
                $this->db->insert('customer_address', array('cust_id' => $cust_id, 'address' => $address, 'pincode' => $pincode, 'state' => $state, 'district' => $district, 'mobileNo' => $mobileno, 'added_on' => date('Y-m-d H:i:s'), 'status' => '1'));
            }
        }
        $member_id = 0;
        $member = 0;
        $date = date('Y-m-d H:i:s');
        $deliveryrate = 0;
        unset($postdata['shop_id']);
        $selected_prod = json_decode($postdata['selected_prods']);
        // print_r($selected_prod);die;
        $deliveryfreeon = $this->db->get_where('deliveryamt', array('id' => 1))->row_array();
        //   if($subprice >=  $deliveryfreeon['amount']){
        //       $deliveryrate=0;
        //       $tot_delivery=0;	
        //   }

        // $cartshop = $this->Api_model->getall_cartuniqshoplist($cust_id, $postdata['shop_id']);
        $cartshop = $this->Api_model->getall_cartuniqshoplist($cust_id);

        if (!empty($cartshop)) {
            foreach ($cartshop as $key => $cartshopprod) {
                $ordertotal = 0;
                $shop_id = $cartshopprod['shop_id'];
                $tot_delivery = 0;
                $cartproduct = $this->Api_model->getall_cartcontentlistshoponselectedprod($cust_id, $shop_id, $selected_prod);
                foreach ($cartproduct as $cartprod) {

                    $m = $cartprod['productdata'];
                    $quantity = $cartprod['qty'];
                    $price = $cartprod['productdata']['online_price'];
                    $subprice = $quantity * $price;
                    $ordertotal += $subprice;

                    // $quantity = $cartprod['qty'];
                    // $price = $cartprod['productdata']['online_price'];
                    // $subprice = $quantity * $price;
                    // $ordertotal += $subprice;
                    // $mrp = $cartprod['productdata']['mrp'];
                    // $totalmrp += ($quantity * $mrp);
                    $deliveryrate = $cartprod['productdata']['delivery_charge'];
                    $tot_delivery =  $tot_delivery + $deliveryrate;
                }
                if ($subprice >=  $deliveryfreeon['amount']) {
                    $deliveryrate = 0;
                    $tot_delivery = 0;
                }
                $orderfinal = $ordertotal + $deliveryrate;
                $payment_method = $postdata['payment_method'];
                $time = time();
                $orderno = 'ORDER-' . random_string('numeric', 4) . $time;
                $shopdetails = $this->Master_model->getall_shopdata(array('t1.id' => $shop_id, 't1.status' => '1'), 'single');
                $locationInfo['lat'] = 'NA';

                $locationInfo['lon'] = 'NA';

                $insertorder = array(
                    'cust_id' => $postdata['cdetail_id'], 'shop_id' => $shop_id, 'order_no' => $orderno,  'delivery_rate' => $tot_delivery, 'delivery_date' => '', 'delivery_time' => '',
                    'delivery_address' => $address, 'delivery_pincode' => $pincode, 'delivery_type' => $d_type, 'delivery_district' => $district, /*'delivery_zone' =>$pincode,*/
                    'delivery_state' => $state, 'delivery_mobileno' => $mobileno, 'order_total' => $orderfinal, 'wallet' => $wallet, 'delivery_status' => '1',
                    'payment_status' => '0', 'cur_time' => $time, 'added_on' => $date, 'payment_method' => $payment_method
                );

                $order_insertstatus = $this->db->insert('order', $insertorder);
                // echo $this->db->last_query();die;

                $insert_id[] = $this->db->insert_id();
                if ($order_insertstatus) {
                    $ins_status = $this->db->insert('order_status', array('order_id' => $insert_id[$key], 'status' => '1', 'added_on' => date('y-m-d H:i:s')));

                    foreach ($cartproduct as $cartprod) {
                        $productdata = $cartprod['productdata'];

                        $quantity = $cartprod['qty'];
                        $price = $productdata['online_price'];

                        $insertproduct = array(
                            'order_id' => $insert_id[$key], 'order_no' => $orderno, 'cat_id' => $productdata['cat_id'], 'attr_id' => $cartprod['attr_id'], 'attr_value' => $cartprod['attr_value'], 'attr_value_name' => $cartprod['attr_value_name'],
                            'pid' => $productdata['id'], 'pcode' => $productdata['pcode'], 'product_name' => $productdata['product_name'],
                            'quantity' => $quantity, 'shop_id' => $shop_id, 'price' => $price, 'added_on' => $date, 'delivery_charge' => $productdata['delivery_charge'], 'mrp' => $productdata['mrp'], 'discount' => $productdata['attr_discount']
                        );

                        $product_insertstatus = $this->db->insert('order_product', $insertproduct);

                        // $upd_stock = $this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`-'$quantity' WHERE `prod_id`='$productdata[id]' AND `attr_value`='$cartprod[attr_value]' AND `shop_id`='$productdata[shop_id]' AND `status` = '1'");
                        // $upd_stockdet = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-'$quantity' WHERE `pid`='$productdata[id]' AND `attr_value`='$cartprod[attr_value]' AND `shop_id`='$productdata[shop_id]' AND `status` = '1'");
                        $upd_stock = $this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`-$quantity WHERE `prod_id`='" . $productdata['id'] . "'  AND `status` = '1'");
                        $upd_stockdet = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-$quantity WHERE `pid`='" . $productdata['id'] . "'  AND `status` = '1'");
                    }
                }
            }
            if ($order_insertstatus) {
                // print_r('hii');die;
                if ($postdata['payment_method'] == 1) {
                    // $payment_session = array('added_on' => $date, 'order_id' => $insert_id);
                    // $this->session->set_userdata($payment_session);
                    foreach ($insert_id as $insertId) {
                        $this->db->update('order', array('payment_status' => '0'), array('id' => $insertId));
                    }
                    $result_cart = $this->db->get_where('cart', array('cust_id' => $cust_id, 'status' => 1))->result_array();

                    foreach ($result_cart as $vllc) {
                        if (in_array($vllc['id'], $selected_prod)) {
                            $uupdata['status'] = 0;
                            $this->db->where(array('cust_id' => $cust_id, 'id' => $vllc['id']));
                            $this->db->update('cart', $uupdata);
                        }
                    }
                    // $uupdata['status']=0;
                    // $this->db->where(array('cust_id' =>$cust_id));
                    // $this->db->update('cart',$uupdata);
                    //   $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id));
                    // $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id, 'shop_id' => $shop_id));

                    $return['status'] = true;
                    $return['mode'] = 'online';
                    $return['msg'] = "Your Order Placed Successfully";
                    $return['order_id'] = array('order_id' => $insert_id[$key], 'order_no' => $orderno, 'order_total' => $orderfinal);
                } elseif ($postdata['payment_method'] == 0) {
                    foreach ($insert_id as $insertId) {
                        $this->db->update('order', array('payment_status' => '0'), array('id' => $insertId));
                    }
                    $result_cart = $this->db->get_where('cart', array('cust_id' => $cust_id, 'status' => 1))->result_array();
                    foreach ($result_cart as $vllc) {
                        if (in_array($vllc['id'], $selected_prod)) {
                            $uupdata['status'] = 0;
                            $this->db->where(array('cust_id' => $cust_id, 'id' => $vllc['id']));
                            $this->db->update('cart', $uupdata);
                        }
                    }
                    // $uupdata['status']=0;
                    // $this->db->where(array('cust_id' =>$cust_id));
                    // $this->db->update('cart',$uupdata);
                    // $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id));
                    foreach ($insert_id as $insertId) {
                        $data = array('order_id' => $insertId, 'bv' => '0', 'price' => $orderfinal, 'payment_method' => $wallet);
                    }
                    $return['status'] = true;
                    $return['mode'] = 'cod';
                    $return['msg'] = "Your Order Placed Successfully !!";
                    $return['order_id'] = array();
                }
            } else {
                $return['status'] = false;
                $return['msg'] = "Order Not Placed !!";
            }
        } else {
            $return['status'] = false;
            $return['msg'] = "Order Is Empty !!";
        }

        return $return;
    }

    public function buynow_placeorder($postdata)
    {
        print_r($postdata);die;
        $return = array();
        $insertproduct = array();
        $insertorder = array();


        $d_type = 'Delivery';
        if (isset($postdata['delivery_state'])) {
            $state = $postdata['delivery_state'];
        } else {
            $state = "";
        }
        if (isset($postdata['delivery_district'])) {
            $district = $postdata['delivery_district'];
        } else {
            $district = "";
        }
        if (isset($postdata['delivery_pincode'])) {
            $pincode = $postdata['delivery_pincode'];
        } else {
            $pincode = "";
        }
        if (isset($postdata['delivery_address'])) {
            $address = $postdata['delivery_address'];
        } else {
            $address = "";
        }
        if (isset($postdata['delivery_mobileno'])) {
            $mobileno = $postdata['delivery_mobileno'];
        } else {
            $mobileno = "";
        }
        if (isset($postdata['wallet_type'])) {
            $wallet = $postdata['wallet_type'];
        } else {
            $wallet = '';
        }


        $cust_id = $postdata['cust_id'];
        if (!empty($postdata['cust_id'])) {
            $prevly_added = $this->db->get_where('customer_address', array('cust_id' => $cust_id, 'address' => $address, 'pincode' => $pincode, 'state' => $state, 'district' => $district))->num_rows();
            if ($prevly_added == 0) {
                $this->db->insert('customer_address', array('cust_id' => $cust_id, 'address' => $address, 'pincode' => $pincode, 'state' => $state, 'district' => $district, 'mobileNo' => $mobileno, 'added_on' => date('Y-m-d H:i:s'), 'status' => '1'));
            }
        }
        $member_id = 0;
        $member = 0;
        $date = date('Y-m-d H:i:s');
        $deliveryrate = 0;
        $productdataa = $this->Api_model->getall_productdatadetail(array('t1.id' => $postdata['prod_id'], 't1.status' => 1, 't2.prod_id' => $postdata['prod_id'], 't1.publish_status' => '1'), 'single', '', array(), array(), '', array(), "");


        $deliveryfreeon = $this->db->get_where('deliveryamt', array('id' => 1))->row_array();
        $order_finaltmp = $productdataa['online_price'] * $postdata['qty'];

        if ($order_finaltmp >=  $deliveryfreeon['amount']) {
            $orderfinal = $order_finaltmp;
            $deliveryrate = 0;
        } else {
            $orderfinal = $productdataa['online_price'] * $postdata['qty'] + $productdataa['delivery_charge'];
            $deliveryrate = $productdataa['delivery_charge'];
        }

        // $tot_delivery=  $tot_delivery + $deliveryrate;
        $payment_method = $postdata['payment_method'];
        $time = time();
        $orderno = 'ORDER-' . random_string('numeric', 4) . $time;
        // $shopdetails = $this->Master_model->getall_shopdata(array('t1.id' => $shop_id, 't1.status' => '1'), 'single');
        $locationInfo['lat'] = 'NA';
        $locationInfo['lon'] = 'NA';

        $insertorder = array(
            'cust_id' => $postdata['cdetail_id'], 'shop_id' => $postdata['shop_id'], 'order_no' => $orderno,  'delivery_rate' => $deliveryrate, 'delivery_date' => '', 'delivery_time' => '',
            'delivery_address' => $address, 'delivery_pincode' => $pincode, 'delivery_type' => $d_type, 'delivery_district' => $district, /*'delivery_zone' =>$pincode,*/
            'delivery_state' => $state, 'delivery_mobileno' => $mobileno, 'order_total' => $orderfinal, 'wallet' => $wallet, 'delivery_status' => '1',
            'payment_status' => '0', 'cur_time' => $time, 'added_on' => $date, 'payment_method' => $payment_method
        );

        $order_insertstatus = $this->db->insert('order', $insertorder);
        $insert_id = $this->db->insert_id();
        if ($order_insertstatus) {
            $ins_status = $this->db->insert('order_status', array('order_id' => $insert_id, 'status' => '1', 'added_on' => date('y-m-d H:i:s')));
            $productdata = $this->Api_model->getall_productdatadetail(array('t1.id' => $postdata['prod_id'], 't1.status' => 1, 't2.prod_id' => $postdata['prod_id'], 't1.publish_status' => '1'), 'single', '', array(), array(), '', array(), "");
            // foreach ($cartproduct as $cartprod) {
            // $productdata = $cartprod['productdata'];
            $quantity = $postdata['qty'];
            $price = $productdata['online_price'];

            $insertproduct = array(
                'order_id' => $insert_id, 'order_no' => $orderno, 'cat_id' => $productdata['cat_id'], 'attr_id' => $postdata['attr_idfinal'], 'attr_value' => $postdata['attr_valuefinal'], 'attr_value_name' => $postdata['attr_value_namefinal'],
                'pid' => $productdata['id'], 'pcode' => $productdata['pcode'], 'product_name' => $productdata['product_name'],
                'quantity' => $quantity, 'shop_id' => $postdata['shop_id'], 'price' => $price, 'added_on' => $date, 'delivery_charge' => $productdata['delivery_charge'], 'mrp' => $productdata['mrp'], 'discount' => $productdata['attr_discount']
            );

            $product_insertstatus = $this->db->insert('order_product', $insertproduct);

            $upd_stock = $this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`-'$quantity' WHERE `prod_id`='$productdata[id]' AND `attr_value`='$productdata[attr_value]' AND `shop_id`='$productdata[shop_id]' AND `status` = '1'");
            $upd_stockdet = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-'$quantity' WHERE `pid`='$productdata[id]' AND `attr_value`='$productdata[attr_value]' AND `shop_id`='$productdata[shop_id]' AND `status` = '1'");
            // }
        }

        if ($order_insertstatus) {
            if ($postdata['payment_method'] == 1) {
                $payment_session = array('added_on' => $date, 'order_id' => $insert_id);
                $this->session->set_userdata($payment_session);
                foreach ($insert_id as $insertId) {
                    $this->db->update('order', array('payment_status' => '0'), array('id' => $insertId));
                }
                $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id, 'shop_id' => $postdata['shop_id']));

                $return['status'] = true;
                $return['mode'] = 'online';
                $return['msg'] = "Your Order Placed Successfully";
                $return['order_id'] = array('order_id' => $insert_id, 'order_no' => $orderno, 'order_total' => $orderfinal);
            } elseif ($postdata['payment_method'] == 0) {
                foreach ($insert_id as $insertId) {
                    $this->db->update('order', array('payment_status' => '0'), array('id' => $insertId));
                }
                $this->db->update('cart', array('status' => '0'), array('cust_id' => $cust_id, 'shop_id' => $postdata['shop_id']));
                foreach ($insert_id as $insertId) {
                    $data = array('order_id' => $insertId, 'bv' => '0', 'price' => $orderfinal, 'payment_method' => $wallet);
                }
                $return['status'] = true;
                $return['mode'] = 'cod';
                $return['msg'] = "Your Order Placed Successfully !!";
                $return['order_id'] = array();
            }
        } else {
            $return['status'] = false;
            $return['msg'] = "Order Not Placed !!";
        }


        return $return;
    }
    // public function getall_cartuniqshoplist($cust_id, $shop_id)
    public function getall_cartuniqshoplist($cust_id)
    {

        // $query = $this->db->group_by('id')->get_where('cart', array('cust_id' => $cust_id, 'status >='=> 1));
        // $cartdb = $query->result_array();
        // return $cartdb;
        $query = $this->db->group_by('shop_id')->get_where('cart', array('cust_id' => $cust_id, 'status' => '1'));
        // $query = $this->db->group_by('shop_id')->get_where('cart', array('cust_id' => $cust_id, 'shop_id' => $shop_id, 'status' => '1'));
        $cartdb = $query->result_array();
        return $cartdb;
    }

    public function getall_cartcontentlistshop($cust_id, $shop_id)
    {


        $query = $this->db->get_where('cart', array('cust_id' => $cust_id, 'shop_id' => $shop_id, 'status >=' => '1'));
        $cartdb = $query->result_array();
        // echo $this->db->last_query();die;


        if (!empty($cartdb)) {
            $cart_productdata  = array();
            foreach ($cartdb as $key => $cart) {
                // print_r($cart);die;
                $cartdata[$key] = $cart;
                // getall_productdataonline
                $cart_productdata = $this->Api_model->getall_productdatadetail(array('t1.id' => $cart['pid'], 't1.status' => 1, 't2.prod_id' => $cart['pid'], 't1.publish_status' => '1'), 'single', '', array(), array(), '', array(), "");
                // $cart_productdata = $this->Api_model->getall_productdataonline3(array('t1.id' => $cart['pid'], 't1.status' => 1, 't2.attr_value' => $cart['attr_value'],'t1.publish_status'=>'1'), 'single','',array(),array(),'',array(),$cart['type']);
                // $cart_productdata = $this->Api_model->getall_productdataonline3(array('t1.id' => $cart['pid'], 't1.status =' => '1', 't2.attr_value' => $cart['attr_value'],'t1.publish_status'=>'1'), 'single','',array(),array(),'',array());
                // getall_productdataonline1 to getall_productdataonline2 replaced 
                // print_r($cart_productdata);die;
                if (!empty($cart_productdata)) {
                    $cartdata[$key]['productdata'] = $cart_productdata;
                } else {
                    unset($cartdata[$key]);
                }
            }
        }
        // print_r($cartdata);die;

        return $cartdata;
    }

    public function getall_cartcontentlistshoponselectedprod($cust_id, $shop_id, $selected_item)
    {

        //    print_r($selected_item);
        $query = $this->db->get_where('cart', array('cust_id' => $cust_id, 'shop_id' => $shop_id, 'status >=' => '1'));
        $cartdb = $query->result_array();
        // echo $this->db->last_query();die;
        // print_r($cartdb);


        if (!empty($cartdb)) {
            $cart_productdata  = array();
            foreach ($cartdb as $key => $cart) {
                if (in_array($cart['id'], $selected_item)) {
                    // print_r($cart['id']);
                    // print_r($cart);die;
                    $cartdata[$key] = $cart;
                    // getall_productdataonline
                    $cart_productdata = $this->Api_model->getall_productdatadetail(array('t1.id' => $cart['pid'], 't1.status' => 1, 't2.prod_id' => $cart['pid'], 't1.publish_status' => '1'), 'single', '', array(), array(), '', array(), "");
                    // $cart_productdata = $this->Api_model->getall_productdataonline3(array('t1.id' => $cart['pid'], 't1.status' => 1, 't2.attr_value' => $cart['attr_value'],'t1.publish_status'=>'1'), 'single','',array(),array(),'',array(),$cart['type']);
                    // $cart_productdata = $this->Api_model->getall_productdataonline3(array('t1.id' => $cart['pid'], 't1.status =' => '1', 't2.attr_value' => $cart['attr_value'],'t1.publish_status'=>'1'), 'single','',array(),array(),'',array());
                    // getall_productdataonline1 to getall_productdataonline2 replaced 
                    // print_r($cart_productdata);die;
                    if (!empty($cart_productdata)) {
                        $cartdata[$key]['productdata'] = $cart_productdata;
                    } else {
                        unset($cartdata[$key]);
                    }
                }
                // die;
            }
        }
        // print_r($cartdata);die;

        return $cartdata;
    }

    public function areadetails()
    {
        $this->db->select('*');
        $this->db->from('area');
        $this->db->where('type', 'state');
        $query = $this->db->get();
        $udetails = $query->result_array();
        return $udetails;
    }
    public function getdistrictname($id)
    {
        $this->db->select('*');
        $this->db->from('area');
        $this->db->where(array('state_id' => $id, 'type' => 'district'));
        $this->db->group_by('name');
        $query = $this->db->get();
        $udetails = $query->result_array();
        return $udetails;
    }

    public function getall_customer_addresslimit5($where = array(), $type = 'all')
    {
        $this->db->select('t1.id,t3.name as state_name,t1.state as state_id,t4.name as district_name,t1.district as district_id,t1.address as address_detail,t1.pincode as pin_code,t1.mobileNo as mobile_no');
        $this->db->from('customer_address as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->join('area as t3', 't1.state = t3.id');
        $this->db->join('area as t4', 't1.district = t4.id');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $this->db->limit('5');
        //$this->db->order_by('t1.id','desc');
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }


    public function getorderlist($where)
    {
        // t1.,
        $this->db->select('t1.id,t1.cust_id,t1.order_no,t1.delivery_rate,t1.delivery_address, t1.delivery_pincode,t1.delivery_mobileno,t1.order_total,t1.payment_method,t1.delivery_status,t1.payment_status,t1.added_on,t1.status,t1.shop_id,t4.name as shop_name,t4.shop_address as shopaddress,t5.name as shopstate_name,t6.name as shopdistrict_name,t4.pincode as shoppincode');
        // 
        $this->db->from('order as t1');
        // $this->db->join('area as t2', 't1.delivery_state=t2.id', 'left');
        // $this->db->join('area as t3', 't1.delivery_district=t3.id', 'left');
        $this->db->join('shopdetail as t4', 't1.shop_id=t4.id', 'left');
        $this->db->join('area as t5', 't4.state_id= t5.id', 'left');
        $this->db->join('area as t6', 't4.district_id= t6.id', 'left');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $qry = $this->db->get();
        $result = $qry->result_array();
        return $result;
    }

    public function getorder_detail2($where = array(), $type = 'all')

    {
        $numrow1 = $this->gettotalorderprodnum1($where);

        // $numrow1=$this->gettotalorderprodnum2($where);
        $this->db->select('t1.*,t2.path as image');
        $this->db->from('order_product as t1');
        $this->db->join('product as t2', 't1.pid=t2.id  AND t2.status=1');
        // AND t1.attr_value = t2.attr_value

        $this->db->where($where);
        $this->db->group_by('t1.id');
        $query2 = $this->db->get();
        $numrow2 = $query2->num_rows();
        if ($numrow1 == $numrow2) {
            $this->db->select('t1.*,t2.image');
            $this->db->from('order_product as t1');
            $this->db->join('productimage as t2', 't1.pid=t2.prod_id AND t1.attr_value = t2.attr_value AND t2.status=1');

            $this->db->where($where);
            $this->db->group_by('t1.id');
            $query = $this->db->get();
        } else {
            $this->db->select('t1.*,t2.path as image');
            $this->db->from('order_product as t1');
            $this->db->join('product as t2', 't1.pid=t2.id  AND t2.status=1');
            // AND t1.attr_value = t2.attr_value
            $this->db->where($where);
            $this->db->group_by('t1.id');
            $query = $this->db->get();
        }
        // $arr = json_decode($resst['image']);
        // $s=0;
        // foreach ($arr as $vl) {
        //     if($s==0){

        //     $newarr = array($vl);
        //     unset($prod_data['path']);
        //     $prod_data['path']= json_encode($newarr);
        //     }
        //     $s++;
        // }
        // unset($resst);

        $newarray = array();
        if ($type == 'all') {
            $return = $query->result_array();
            foreach ($return as $vll) {
                $tmp = json_decode($vll['image']);
                $vll['image'] = json_encode($tmp[0]);
                $newarray[] = $vll;
            }
        } else {
            $newarray = $query->row_array();
        }
        return $newarray;
    }
    public function gettotalorderprodnum1($where)
    {
        $this->db->select('t1.*,t2.image');
        $this->db->from('order_product as t1');
        $this->db->join('productimage as t2', 't1.pid=t2.prod_id AND t1.attr_value = t2.attr_value AND t2.status=1');

        $this->db->where($where);
        $this->db->group_by('t1.id');
        $query1 = $this->db->get();
        $numrow1 = $query1->num_rows();
        return $numrow1;
    }

    public function  updateprod($data, $detail_id)
    {
        unset($data['token']);
        $this->db->where(array('id' => $detail_id));
        $qry = $this->db->update('customer_detail', $data);
        // echo $this->db->last_query();die;
        if ($qry == true) {
            return true;
        } else {
            return false;
        }
    }

    public function save_shopdetail($postdata, $user_id)
    {
        //    echo PRE;
        // print_r($_FILES);
        //    print_r($postdata);die;
        // save_shopdetail

        $return = array();
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        // $query1 = $this->db->get_where('shopdetail', array('name' => $postdata['name'], 'status' => '1'));
        // if ($query1->num_rows() == 0) {
        $query = $this->db->get_where('shopdetail', array('username' => $postdata['mobile'], 'password' => $postdata['password'], 'status' => '1'));
        if ($query->num_rows() == 0) {
            $shop_id = $postdata['shop_id'];
            unset($postdata['shop_id']);

            if ($shop_id == 0) {

                $insertstatus = $this->db->insert('shopdetail', $postdata);

                $insertid = $this->db->insert_id();
                $formd = $this->db->get_where('shopdetail', array('id' => $insertid))->row_array();
                if ($insertstatus) {
                    $password = $postdata['password'];
                    $role = 2;
                    $salt = random_string('alnum', 16);
                    $date = date('Y-m-d H:i:s');
                    $enc_password = md5($password . SITE_SALT . $salt);
                    $userInsertData = array(
                        'username' => $postdata['mobile'], 'mobile' => $postdata['mobile'], 'name' => $postdata['partner_name'], 'email' => $postdata['email'],
                        'password' => $enc_password, 'vp' => $password, 'role' => $role, 'salt' => $salt, 'refer_table' => 'shopdetail', 'row_id' => $insertid, 'created_on' => $date, 'status' => '1'
                    );
                    $finalstatus = $this->db->insert('users', $userInsertData);
                    $franchise_idd = $this->db->insert_id();
                    $updata['shop_id'] = $franchise_idd;
                    $this->db->where(array('detail_id' => $user_id));
                    $this->db->update('customer_login', $updata);

                    $message = 'New Shop Added' . $postdata['username'];
                    $queryies = $this->db->insert('notice', array('role' => 'shop', 'message' => $message));
                    if ($finalstatus) {
                        $return['status'] = true;
                        $return['msg'] = 'Shop Registration in Progress!!';
                        $return['formd'] = $formd;
                    } else {
                        $return['status'] = false;
                        $return['msg'] = 'Not Added as Dashboard User !!';
                    }
                } else {
                    $return['status'] = false;
                    $return['msg'] = 'Shop Detail Not Saved !!';
                }
            } else {
                // print_r('hii');die;
                $udetail = $this->db->get_where('users', array('id' => $shop_id))->row_array();
                $this->db->where(array('id' => $udetail['row_id']));
                $insertstatus = $this->db->update('shopdetail', $postdata);


                // echo $this->db->last_query();die;
                $insertid = $shop_id;
                if ($insertstatus) {

                    $password = $postdata['password'];
                    $role = 2;
                    $salt = random_string('alnum', 16);
                    $date = date('Y-m-d H:i:s');
                    $enc_password = md5($password . SITE_SALT . $salt);
                    $userInsertData = array(
                        'username' => $postdata['mobile'], 'mobile' => $postdata['mobile'], 'name' => $postdata['partner_name'], 'email' => $postdata['email'],
                        'password' => $enc_password, 'vp' => $password, 'role' => $role, 'salt' => $salt, 'refer_table' => 'shopdetail',  'created_on' => $date, 'status' => '1'

                    );
                    $this->db->where(array('id' => $insertid));
                    $finalstatus = $this->db->update('users', $userInsertData);

                    $formd = $this->db->get_where('shopdetail', array('id' => $udetail['row_id']))->row_array();

                    $updata['shop_id'] = $insertid;
                    $this->db->where(array('detail_id' => $user_id));
                    $this->db->update('customer_login', $updata);
                    echo $this->db->last_query();
                    die;
                    $return['status'] = true;
                    $return['msg'] = 'Shop detail Updated Successfully !!';
                    $return['formd'] = $formd;
                } else {
                    $return['status'] = false;
                    $return['msg'] = 'Shop Detail Not Updated !!';
                }
            }
        } else {
            $return['status'] = false;
            $return['msg'] = 'Already a username and password combination added !!';
        }
        // } else {
        //     $return['status'] = false;
        //     $return['msg'] = 'Bussiness Name /Shop Name Already Added !!';
        // }
        return $return;
    }

    public function saveaddharra($data)
    {
        $shop_id = $data['shopd_id'];
        unset($data['shopd_id']);
        $this->db->where(array('id' => $shop_id));
        $Res = $this->db->update('shopdetail', $data);
        // echo $this->db->last_query();die;
        if ($Res == true) {
            return true;
        } else {
            return false;
        }
    }

    public function savepandetail($data)
    {
        $shopd_id = $data['shopd_id'];
        unset($data['shopd_id']);
        $this->db->where(array('id' => $shopd_id));
        $res = $this->db->update('shopdetail', $data);
        if ($res == true) {
            return true;
        } else {
            return false;
        }
    }

    public function saveflicensedetail($data)
    {
        $shopd_id = $data['shopd_id'];
        unset($data['shopd_id']);
        $this->db->where(array('id' => $shopd_id));
        $res = $this->db->update('shopdetail', $data);
        if ($res == true) {
            return true;
        } else {
            return false;
        }
    }

    public function savegstdetail($data)
    {
        $shopd_id = $data['shopd_id'];
        unset($data['shopd_id']);
        $this->db->where(array('id' => $shopd_id));
        $res = $this->db->update('shopdetail', $data);
        if ($res == true) {
            return true;
        } else {
            return false;
        }
    }

    public function savebankdetaildetail($data)
    {
        $shopd_id = $data['shopd_id'];
        unset($data['shopd_id']);
        $this->db->where(array('id' => $shopd_id));
        $res = $this->db->update('shopdetail', $data);
        if ($res == true) {
            return true;
        } else {
            return false;
        }
    }
    public function saveaddressdetail($data)
    {
        $shopd_id = $data['shopd_id'];
        unset($data['shopd_id']);
        $this->db->where(array('id' => $shopd_id));
        $res = $this->db->update('shopdetail', $data);
        if ($res == true) {
            return true;
        } else {
            return false;
        }
    }
}
