<?php
class Master_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->db_debug = false;
    }
    public function save_blog($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        unset($data['addproducts']);
        $status = $this->db->insert('blog', $data);
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    
    public function getlist()
    {
        $this->db->select('*');
        $this->db->from('users');
        $this->db->where(array('status' => 1, 'refer_table' => 'shopdetail'));
        $qry = $this->db->get();
        $Result = $qry->result_array();
        return $Result;
    }
    public function save_category($data)
    {

        $data['added_on'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('category', $data);
        //echo $this->db->last_query();die;
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function update_category($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $editid = $data['editid'];
        unset($data['editid']);
        $status = $this->db->update('category', $data, array('id' => $editid));
        //echo $this->db->last_query();die;        
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function userlist_model($type = 'all')
    {
        $this->db->where('t1.status', 3);
        $this->db->select('t1.*,t2.vp');
        $this->db->from('customer_detail t1');
        $this->db->join("customer_login t2", "t1.id=t2.detail_id", "left");
        $qry = $this->db->get();
        if ($type == 'all') {
            $return = $qry->result_array();
        } else {
            $return = $qry->row_array();
        }
        return $return;
    }
    public function userlistblock_model($type = 'all')
    {
        $this->db->where('t1.status', 0);
        $this->db->select('t1.*,t2.vp');
        $this->db->from('customer_detail t1');
        $this->db->join("customer_login t2", "t1.id=t2.detail_id", "left");
        $qry = $this->db->get();
        if ($type == 'all') {
            $return = $qry->result_array();
        } else {
            $return = $qry->row_array();
        }
        return $return;
    }
    public function getall_category($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('category', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_giftoption($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('gift', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_offer($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('offerarea', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function save_subcategory($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('subcategory', $data);
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function save_offerarea($data)
    {
        $data['added_on'] = date('Y-m-d');
        $status = $this->db->insert('offerarea', $data);
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function update_subcategory($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $editid = $data['editid'];
        unset($data['editid']);
        $status = $this->db->update('subcategory', $data, array('id' => $editid));

        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function getall_subcategory($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as catname,t2.slug as catslug');
        $this->db->from('subcategory as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_subcategoryup($where = array(), $type = 'all')
    {
        $this->db->select('t1.*, t2.name as catname');
        $this->db->from('subcategory as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_quantity($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as catname,t2.slug as catslug');
        $this->db->from('subcategory as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->join('brand as t3', 't1.cat_id = t3.cat_id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function save_lowcategory($data)
    {

        $data['added_on'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('lowcategory', $data);
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function update_lowcategory($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $editid = $data['editid'];
        unset($data['editid']);
        $status = $this->db->update('lowcategory', $data, array('id' => $editid));

        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function getall_lowcategory($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as catname,t2.slug as catslug,t3.name as subcatname,t3.slug as subcatslug');
        $this->db->from('lowcategory as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->join('subcategory as t3', 't1.subcat_id = t3.id');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();


        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_lowcategoryup($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t3.name as subcatname,t3.slug as subcatslug, t2.name as catname');
        $this->db->from('lowcategory as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->join('subcategory as t3', 't1.subcat_id = t3.id');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_brand($where = array(), $type = 'all')
    {

        $this->db->select('t1.*,t2.name as catname,t2.slug as catslug');
        $this->db->from('brand as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function save_brand($data)
    {

        $data['added_on'] = date('Y-m-d H:i:s');
        $status = $this->db->insert('brand', $data);
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function delete_userstatus($postdata)
    {
        $data = array('status' => 0);
        $where = array('id' => $postdata['id']);
        $query = $this->db->update('customer_detail', $data, $where);
        return $query;
    }
    public function unblock_userstatus($postdata)
    {
        $data = array('status' => 1);
        $where = array('id' => $postdata['id']);
        $query = $this->db->update('customer_detail', $data, $where);
        return $query;
    }
    public function update_brand($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $editid = $data['editid'];
        unset($data['editid']);
        $status = $this->db->update('brand', $data, array('id' => $editid));

        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function getall_gstrate($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('gstrate', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function getall_area($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('area', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function save_location($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $insert_status = $this->db->insert('location', $data);
        // $status=$this->db->insert('location',$data);
        //  echo $this->db->last_query();die;
        if ($insert_status) {
            // echo "hii";die;
            return true;
        } else {
            // echo "hlo";die;
            return $this->db->error();
        }
    }

    public function getall_location($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as statename,t3.name as districtname');
        $this->db->from('location as t1');
        $this->db->join('area as t2', 't1.state_id=t2.id');
        $this->db->join('area as t3', 't1.district_id=t3.id');
        $this->db->where($where);
        $query = $this->db->get();
        if ($query) {
            if ($type == 'all') {
                return $query->result_array();
            } else {
                return $query->row_array();
            }
        } else {
            return false;
        }
    }


    // public function saveproduct($data){
    //     $post_subcat = $data['subcat_id'];
    //     $post_lowcat = $data['lowcat_id'];
    //     if(empty($data['publish_status'])){
    //         $publish_status=0;
    //     }else{
    //         $publish_status=$data['publish_status'];
    //     }

    //     if(!empty($data['attr_id'])){
    // 		$price_attr = array();
    // 		foreach($data['attr_id'] as $key=>$attr_id){
    // 			if(!empty($data['price_variant'][$key])){
    // 				$priceattr[]=$attr_id;
    // 			}
    // 		}
    // 		$price_attr = json_encode($priceattr);
    // 	}
    //     $attr_id=json_encode($data['attr_id']);
    //     $attr_value=json_encode($data['attr_value']);

    //     $subcat = $post_subcat;
    //     $lowcat =$post_lowcat;

    //     $pcode = 'PROD-'.random_string('numeric',8);
    //     $added_on=date('Y/m/d H:m:s');
    //     if(!empty($data['gst_rate'])){
    //         $insertdata = array(
    //        'product_name' => $data['product_name'], 'cat_id' => $data['cat_id'],'pcode'=>$pcode,'added_on'=>$added_on,'gst_rate' => $data['gst_rate'], 'prodtype' => $data['prodtype'],'subcat_id' => $subcat, 'lowcat_id' => $lowcat,'publish_status'=>$publish_status,'shop_id'=>$data['shop_id'],'path' => $data['path'],'desp' =>$data['desp'],'attr_id'=>$attr_id,'attr_value'=>$attr_value,'price_attr'=>$price_attr,'delivery_charge'=>$data['delivery_charge']);
    //     }
    //     else{
    //          $insertdata = array(
    //        'product_name' => $data['product_name'], 'cat_id' => $data['cat_id'],'pcode'=>$pcode,'added_on'=>$added_on,
    //        'prodtype' => $data['prodtype'],'subcat_id' => $subcat, 'lowcat_id' => $lowcat,'publish_status'=>$publish_status,'shop_id'=>$data['shop_id'],'path' => $data['path'],'desp' =>$data['desp'],'attr_id'=>$attr_id,'attr_value'=>$attr_value,'price_attr'=>$price_attr,'delivery_charge'=>$data['delivery_charge']);
    //     }


    // 	$insert_status = $this->db->insert('product',$insertdata);



    //     $attr_val = json_decode($attr_value);
    //     $last_id = $this->db->insert_id();



    //     foreach ($attr_val as $key => $valuejson){
    //         // $atta_value=json_decode($valuejson['attr_value']);

    //         if(is_array($valuejson)){ 
    //         $attr_val = json_encode($valuejson);
    //         }
    //     }
    //      $insertimage =array(
    //             'prod_id' =>$last_id,
    //             'attr_value' =>$price_attr,
    //             'image' =>$data['path'],
    //             'added_on'=>date('Y-m-d H:i:s')
    //          );


    //       $insertstatus = $this->db->insert('productimage',$insertimage);



    //     // stock add 
    //           $check_stock=$this->Stock_model->check_stock(array('pid'=>$last_id,'pcode'=>$pcode,'attr_value'=>$attr_val,'shop_id'=>$data['shop_id']));
    //         if($check_stock){
    //            $stock_id=$check_stock['id'];
    //         }else{
    //             $ins_stock=$this->db->insert('stock',array('pid'=>$last_id,'pcode'=>$pcode,'attr_value'=>$attr_val,'shop_id'=>$data['shop_id'],'role'=>$data['role'],'added_on'=>date('Y-m-d H:i:s')));
    //             $stock_id=$this->db->insert_id();
    //         }


    //     // end stock added

    // 	if($insert_status && $insertstatus ){
    // 		// $product_id = $this->db->insert_id();
    //         $product_id = $last_id;
    // 		$AttrPriceValue = $data['attr_pricevalue'];
    // 		if(!empty($AttrPriceValue)){
    // 			$check_status = array();$i=0;
    // 			foreach($AttrPriceValue as $key=>$price_attr){$i++;
    // 				if(!empty($data['barcode'][$key])){
    //                     $insert_attr = array(
    //                     'prod_id'=>$product_id,
    //                     'barcode'=>$data['barcode'][$key],  
    //                     'attr_value'=>$price_attr,
    //                     'attr_price'=>$data['attr_price'][$key],
    //                     'attr_offerprice'=> $data['attr_offerprice'][$key],                    
    //                     'attr_discount'=>$data['attr_discount'][$key],
    //                     'avail_status'=>$data['avail_status'][$key],
    //                     'added_on'=>date('Y-m-d H:i:s'),
    //                     'shop_id'=>$data['shop_id'],
    //                     'status'=>'1'
    //                 );
    //                 }
    //                 else{
    //                     $insert_attr = array(
    //                     'prod_id'=>$product_id,
    //                     'attr_value'=>$price_attr,
    //                     'attr_price'=>$data['attr_price'][$key],
    //                     'attr_offerprice'=> $data['attr_offerprice'][$key],                  
    //                     'attr_discount'=>$data['attr_discount'][$key],
    //                     'avail_status'=>$data['avail_status'][$key],
    //                     'added_on'=>date('Y-m-d H:i:s'),
    //                     'shop_id'=>$data['shop_id'],
    //                     'status'=>'1' );

    //                 }
    // 				if($i == 1){
    // 					$insert_attr['attr_primary'] = 1;
    // 					$insert_attr['avail_status'] = 1;
    // 				}
    //                   $this->load->library('zend');
    //             $this->zend->load('Zend/Barcode');
    //             //generate barcode
    //             $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $data['barcode'][$key], 'barHeight' => 20, 'drawText' =>false, 'factor' => 2), array())->draw($data['barcode'][$key],$data['barcode'][$key]);
    //             $imagename = 'assets/images/admin/barcodes/' . $data['barcode'][$key] . '.png';
    //             $sts = imagepng($imageResource, $imagename);
    //             if ($sts == 1) {
    //                 $insert_attr['barcode_img'] = $imagename;
    //             }
    // 				$discount_price = round($data['attr_price'][$key]-($data['attr_price'][$key]*($data['attr_discount'][$key]/100)),2);


    // 				$check_status[] = $this->db->insert('product_detail',$insert_attr);

    //                  $insert_stockdetail = array(
    //             'stock_id'=>$stock_id,
    //             'batch_no'=>rand(1111,9999).$stock_id,
    //             'pid'=>$last_id,
    //             'attr_value'=>$price_attr,
    //             'quant'=>1,
    //             'stock_type'=>"ADD",
    //             'remark'=>"SELF ADD",
    //             'mfd'=>$data['mfd'],
    //             'mrp'=>$data['attr_price'][$key],
    //             'online_price'=>$data['attr_offerprice'][$key],
    //             'rate'=>$data['attr_discount'][$key],
    //             'expiry'=>$data['expiry'],
    //             'shop_id'=>$data['shop_id'],
    //             'role'=>$data['role'],
    //             'made_on' => date('Y-m-d h:i:s'),
    //             'status'=> 1,
    //           );
    //             $check_stock[]= $this->db->insert('stock_detail',$insert_stockdetail);

    //                 // $rec_id=$this->db->insert_id();

    // 			}



    // 			if(in_array(false,$check_status)){

    // 				$this->db->delete('product',array('id'=>$product_id));
    // 				$this->db->delete('product_detail',array('prod_id'=>$product_id));
    // 				$return['status'] = false;
    // 				$return['msg'] = 'Something Went Wrong While Adding Product.';
    // 			}else{
    // 				$return['status'] = true;
    // 				$return['msg'] = 'Product Added Successfully !!';
    // 			}
    // 		}else{
    // 			$product_id = $this->db->insert_id();
    // 			$this->db->delete('product',array('id'=>$product_id));
    // 			$return['status'] = false;
    // 			$return['msg'] = 'Product Not Added as Error In Price Table';
    // 		}
    // 	}else{
    // 		$return['status'] = false;
    // 		$return['msg'] = 'Product Not Added!!';
    // 	}
    // 	return $return;
    // }


    public function saveproduct($data)
    {
        $post_subcat = $data['subcat_id'];
        $post_lowcat = $data['lowcat_id'];
        // $data['cat_id'] = 0;
        if (empty($data['publish_status'])) {
            $publish_status = 0;
        } else {
            $publish_status = $data['publish_status'];
        }

        if (!empty($data['attr_id'])) {
            $price_attr = array();
            foreach ($data['attr_id'] as $key => $attr_id) {
                if (!empty($data['price_variant'][$key])) {
                    $priceattr[] = $attr_id;
                }
            }
            $price_attr = json_encode($priceattr);
        }
        $attr_id = json_encode($data['attr_id']);
        $arr1[] = $data['attr_value'][0];
        $arr2[] = $arr1;
        $attr_value = json_encode($arr2);
        unset($arr1);
        unset($arr2);

        $subcat = $post_subcat;
        $lowcat = $post_lowcat;
        $rst = random_string('numeric', 8);
        $pcode = 'PROD-' . $rst;
        $added_on = date('Y/m/d H:m:s');
        if (!empty($data['gst_rate'])) {
            $insertdata = array(
                'product_name' => $data['product_name'], 'cat_id' => $data['cat_id'], 'pcode' => $pcode, 'added_on' => $added_on, 'gst_rate' => $data['gst_rate'], 'prodtype' => $data['prodtype'], 'subcat_id' => $subcat, 'lowcat_id' => $lowcat, 'publish_status' => $publish_status, 'shop_id' => $data['shop_id'], 'path' => $data['path'], 'desp' => $data['desp'], 'attr_id' => $attr_id, 'attr_value' => $attr_value, 'price_attr' => $price_attr, 'delivery_charge' => $data['delivery_charge'], 'brand_id'=>$data['brand_id']
            );
        } else {
            $insertdata = array(
                'product_name' => $data['product_name'], 'cat_id' => $data['cat_id'], 'pcode' => $pcode, 'added_on' => $added_on,
                'prodtype' => $data['prodtype'], 'subcat_id' => $subcat, 'lowcat_id' => $lowcat, 'publish_status' => $publish_status, 'shop_id' => $data['shop_id'], 'path' => $data['path'], 'desp' => $data['desp'], 'attr_id' => $attr_id, 'attr_value' => $attr_value, 'price_attr' => $price_attr, 'delivery_charge' => $data['delivery_charge'], 'brand_id'=>$data['brand_id']
            );
        }

        // print_r($insertdata);die;
        $insert_status = $this->db->insert('product', $insertdata);
        $attr_val = json_decode($attr_value);
        $last_id = $this->db->insert_id();
        foreach ($data['attr_value'][0] as $val) {
            // echo $this->db->last_query();die;
            foreach ($attr_val as $key => $valuejson) {
                // $atta_value=json_decode($valuejson['attr_value']);

                if (is_array($valuejson)) {
                    $attr_val = json_encode($valuejson);
                }
            }
            $insertimage = array(
                'prod_id' => $last_id,
                'attr_value' => $price_attr,
                'image' => $data['path'],
                'added_on' => date('Y-m-d H:i:s')
            );


            $insertstatus = $this->db->insert('productimage', $insertimage);
            //   echo $this->db->last_query();die;




            // stock add 
            $check_stock = $this->Stock_model->check_stock(array('pid' => $last_id, 'pcode' => $pcode, 'attr_value' => $attr_val, 'shop_id' => $data['shop_id']));
            if ($check_stock) {
                $stock_id = $check_stock['id'];
            } else {
                $ins_stock = $this->db->insert('stock', array('pid' => $last_id, 'pcode' => $pcode, 'attr_value' => $attr_val, 'shop_id' => $data['shop_id'], 'role' => $data['role'], 'added_on' => date('Y-m-d H:i:s')));
                $stock_id = $this->db->insert_id();
            }


            // end stock added

            if ($insert_status && $insertstatus) {
                // $product_id = $this->db->insert_id();
                $product_id = $last_id;
                $AttrPriceValue = $data['attr_pricevalue'];
                // print_r($AttrPriceValue);die;
                // Array ( [0] => "1" [1] => "2" )
                if (!empty($AttrPriceValue)) {
                    $check_status = array();
                    $i = 0;
                    foreach ($AttrPriceValue as $key => $price_attr) {
                        $i++;
                        $valtmp = '"' . $val . '"';
                        if ($price_attr == $valtmp) {
                            $added = $product_id + 7;
                            $bar = $added . $rst;

                            // if(!empty($data['barcode'][$key])){
                            $insert_attr = array(
                                'prod_id' => $product_id,
                                // 'barcode'=>$data['barcode'][$key], 
                                'barcode' => $bar,
                                'attr_value' => $price_attr,
                                'attr_price' => $data['attr_price'][$key],
                                'attr_offerprice' => $data['attr_offerprice'][$key],
                                'attr_discount' => $data['attr_discount'][$key],
                                'avail_status' => $data['avail_status'][$key],

                                'attr_stock_qty' => $data['attr_stock_qty'][$key],
                                'added_on' => date('Y-m-d H:i:s'),
                                'shop_id' => $data['shop_id'],
                                'status' => '1'
                            );
                            // }
                            // else{
                            //     $insert_attr = array(
                            //     'prod_id'=>$product_id,
                            //     'attr_value'=>$price_attr,
                            //     'attr_price'=>$data['attr_price'][$key],
                            //     'attr_offerprice'=> $data['attr_offerprice'][$key],                  
                            //     'attr_discount'=>$data['attr_discount'][$key],
                            //     'avail_status'=>$data['avail_status'][$key],
                            //     'added_on'=>date('Y-m-d H:i:s'),
                            //     'shop_id'=>$data['shop_id'],
                            //     'status'=>'1' );

                            // }
                            // if($i == 1){
                            $insert_attr['attr_primary'] = 1;
                            $insert_attr['avail_status'] = 1;
                            // }
                            //       $this->load->library('zend');
                            // $this->zend->load('Zend/Barcode');
                            //generate barcode
                            $this->load->library('zend');
                            $this->zend->load('Zend/Barcode');
                            $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $bar), array())->draw($code = Null, $code = null);
                            imagepng($imageResource, 'assets/images/barcodes/barc-' . $bar . '.png');
                            $insert_attr['barcode_img'] = 'assets/images/barcodes/barc-' . $bar . '.png';
                            unset($rst);

                            unset($bar);
                            // $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $data['barcode'][$key], 'barHeight' => 20, 'drawText' =>false, 'factor' => 2), array())->draw($data['barcode'][$key],$data['barcode'][$key]);
                            // $imagename = 'assets/images/admin/barcodes/' . $data['barcode'][$key] . '.png';
                            // $sts = imagepng($imageResource, $imagename);
                            // if ($sts == 1) {
                            //     $insert_attr['barcode_img'] = $imagename;
                            // }
                            $discount_price = round($data['attr_price'][$key] - ($data['attr_price'][$key] * ($data['attr_discount'][$key] / 100)), 2);


                            $check_status[] = $this->db->insert('product_detail', $insert_attr);

                            if ($data['attr_stock_qty'][$key]) {
                                $st_qty = $data['attr_stock_qty'][$key];
                            } else {
                                $st_qty = 1;
                            }

                            $insert_stockdetail = array(
                                'stock_id' => $stock_id,
                                'batch_no' => rand(1111, 9999) . $stock_id,
                                'pid' => $last_id,
                                'attr_value' => $price_attr,
                                'quant' => $st_qty,
                                'stock_type' => "ADD",
                                'remark' => "SELF ADD",
                                'mfd' => $data['mfd'],
                                'mrp' => $data['attr_price'][$key],
                                'online_price' => $data['attr_offerprice'][$key],
                                'rate' => $data['attr_discount'][$key],
                                'expiry' => $data['expiry'],
                                'shop_id' => $data['shop_id'],
                                'role' => $data['role'],
                                'made_on' => date('Y-m-d h:i:s'),
                                'status' => 1,
                            );
                            $check_stock[] = $this->db->insert('stock_detail', $insert_stockdetail);
                            // $rec_id=$this->db->insert_id();

                        }



                        if (in_array(false, $check_status)) {
                            $this->db->delete('product', array('id' => $product_id));
                            $this->db->delete('product_detail', array('prod_id' => $product_id));
                            $return['status'] = false;
                            $return['msg'] = 'Something Went Wrong While Adding Product.';
                        } else {
                            $return['status'] = true;
                            $return['msg'] = 'Product Added Successfully !!';
                        }
                    }
                } else {
                    $product_id = $this->db->insert_id();
                    $this->db->delete('product', array('id' => $product_id));
                    $return['status'] = false;
                    $return['msg'] = 'Product Not Added as Error In Price Table';
                }
            } else {
                $return['status'] = false;
                $return['msg'] = 'Product Not Added!!';
            }
        }
        return $return;
    }


    public function update_product($data)
    {
        // echo PRE;
        // print_r($data);die;
        // die;

        $userid = $this->session->user;
        $shopdata = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdata['id'];
        $editids = $data['pid'];
        if (!empty($data['attr_id'])) {
            $price_attr = array();
            foreach ($data['attr_id'] as $key => $attr_id) {
                if (!empty($data['price_variant'][$key])) {
                    $priceattr[] = $attr_id;
                }
            }
            $price_attr = json_encode($priceattr);
        }
        if ($data['path'] != "") {
            $updatedata['path'] = $data['path'];
        }
        if (isset($data['attr_id'])) {
            $updatedata['attr_id'] = json_encode($data['attr_id']);
        }
        if (isset($data['attr_value'])) {
            $updatedata['attr_value'] = json_encode($data['attr_value']);
        }
        if (isset($price_attr)) {
            $updatedata['price_attr'] = $price_attr;
        }
        $updatedata['desp'] = $data['desp'];
        $updatedata['delivery_charge'] = $data['delivery_charge'];
        $updatedata['gst_rate'] = $data['gst_rate'];
        $updatedata['subcat_id'] = $data['subcat_id'];
        $updatedata['lowcat_id'] = $data['lowcat_id'];
        $update_status = $this->db->update('product', $updatedata, array('id' => $editids));
        if ($update_status) {
            $AttrPriceValue = $data['attr_pricevalue'];
            if (!empty($AttrPriceValue)) {
                $check_status = array();
                $i = 0;
                foreach ($AttrPriceValue as $key => $price_attr) {
                    $i++;
                    $update_attr = array(
                        'prod_id' => $editids,
                        // 'barcode'=>$data['barcode'][$key],	
                        'attr_value' => $price_attr,
                        'attr_primary' => $data['attr_primary'][$key],
                        'attr_price' => $data['attr_price'][$key],
                        'attr_offerprice' => $data['attr_offerprice'][$key],
                        // 'attr_profit'=>$data['attr_profit'][$key],
                        // 'attr_rv'=>$data['attr_rv'][$key],						
                        // 'attr_pv'=>$data['attr_pv'][$key],						
                        'attr_discount' => $data['attr_discount'][$key],
                        'avail_status' => $data['avail_status'][$key],
                        'shop_id' => $shop_id,
                        'added_on' => date('Y-m-d H:i:s'),
                        'status' => '1'
                    );
                    if (!empty($data['attr_primary'])) {
                        if ($data['attr_primary'][$key] == 1) {
                            $update_attr['avail_status'] = 1;
                        }
                    } else {
                        $update_attr['attr_primary'] = 0;
                    }
                    $discount_price = round($data['attr_price'][$key] - ($data['attr_price'][$key] * ($data['attr_discount'][$key] / 100)), 2);

                    if ($i == 1) {
                        if (empty($data['attr_primary'])) {
                            $update_attr['attr_primary'] = 1;
                        }
                        $this->db->update('product_detail', $update_attr, array('prod_id' => $editids, 'status' => '1'));
                    }
                    $this->load->library('zend');
                    $this->zend->load('Zend/Barcode');
                    //generate barcode
                    $imageResource = Zend_Barcode::factory('code128', 'image', array('text' => $data['barcode'][$key], 'barHeight' => 20, 'drawText' => false, 'factor' => 2), array())->draw($data['barcode'][$key], $data['barcode'][$key]);
                    $imagename = 'assets/images/admin/barcodes/' . $data['barcode'][$key] . '.png';
                    $sts = imagepng($imageResource, $imagename);
                    if ($sts == 1) {
                        // $update_attr['barcode_img'] = $imagename;
                    }
                    $check_status[] = $this->db->update('product_detail', $update_attr, array('prod_id' => $editids, 'status' => '1'));
                }
                $update_stockdetail = array(
                    'pid' => $editids,
                    'attr_value' => $price_attr,
                    'mrp' => $data['attr_price'][$key],
                    'online_price' => $data['attr_offerprice'][$key],
                    'rate' => $data['attr_discount'][$key],
                    'made_on' => date('Y-m-d H:i:s'),
                    'status' => '1'
                );
                $update_stock = array(
                    'pid' => $editids,
                    'attr_value' => $price_attr,
                );
                if ($data['path'] != "") {
                    $insertimage = array(
                        'prod_id' => $editids,
                        'attr_value' => $price_attr,
                        'image' => $data['path'],
                        'added_on' => date('Y-m-d H:i:s'),
                    );
                    $insertstatus = $this->db->update('productimage', $insertimage, array('prod_id' => $editids, 'status' => '1'));
                }

                $this->db->update('stock_detail', $update_stockdetail, array('pid' => $editids, 'status' => '1'));
                $this->db->update('stock', $update_stock, array('pid' => $editids, 'status' => '1'));
                if (in_array(false, $check_status)) {
                    // $this->db->delete('product',array('id'=>$editids));
                    // $this->db->delete('product_detail',array('pid'=>$editids));


                    $return['status'] = false;
                    $return['msg'] = 'Something Went Wrong While Updating Product.';
                } else {
                    $return['status'] = true;
                    $return['msg'] = 'Product Updated Successfully !!';
                }
            } else {
                $this->db->delete('product', array('id' => $editids));
                $return['status'] = false;
                $return['msg'] = 'Product Not Updated as Error In Price Table';
            }
        } else {
            $return['status'] = false;
            $return['msg'] = 'Product Not Updated!!';
        }
        return $return;

        //     if (isset($desp) && !empty($desp)) {
        //         // update or insert desp of product
        //         $query = $this->db->get_where('product_detail', array('prod_id' => $editids));
        //         $count = $query->num_rows();

        //         if ($count > 0) {
        //             // update
        //             $date = date('Y-m-d H:i:s');
        //             $this->db->update('product_detail', array('desp' => $desp, 'added_on' => $date), array('prod_id' => $editids, 'status' => '1'));

        //         } else {
        //             // insert
        //             $date = date('Y-m-d H:i:s');
        //             $this->db->insert('product_detail', array('desp' => $desp, 'prod_id' => $editids, 'added_on' => $date));
        //             //echo $this->db->last_query();die;
        //         }
        //     }
        //     //echo PRE;print_r($updatedata);die;
        //     $update_status = $this->db->update('product', $updatedata, array('id' => $editids));

        //     if (!empty($variant_id)) {
        //         $v_updatedata = array();
        //         foreach ($variant_id as $key => $vid){
        //             $v_updatedata['variant_price'] = $variant_price[$key];
        //             $v_updatedata['discount'] = $discount[$key];
        //             $v_updatedata['variant_id'] = $newvariant_id[$key];
        //             $shop_id = $shop_id[$key];
        //             if ($discount[$key] != 0) {
        //                 $vprice = $variant_price[$key];
        //                 $disc_percent = $discount[$key] / 100;
        //                 $disc_price = round($vprice - ($vprice * $disc_percent));
        //             } else {
        //                 $disc_price = $variant_price[$key];
        //             }
        //             $v_updatedata['variant_offerprice'] = $disc_price;
        //             $update_status = $this->db->update('product_variant', $v_updatedata, array('pid' => $editids, 'variant_id' => $vid,'shop_id'=>$shop_id));
        //             if($update_status){
        //                 // update admin_stock
        //                 $this->db->update('admin_stock',array('variant_id'=>$newvariant_id[$key]),array('pid'=>$editids,'variant_id' => $vid,'shop_id'=>$shop_id,'status'=>'1'));
        //             }
        //             //echo $this->db->last_query();die;
        //         }
        //     }
        //     if ($update_status) {
        //         return true;
        //     } else {
        //         return false;
        //     }
        // }

        // public function getcount_product($cat_id)
        // {
        //     $where = array('cat_id' => $cat_id, 'status' => '1', 'publish_status' => '1');
        //     $query = $this->db->get_where('product', $where);
        //     $count = $query->num_rows();
        //     return $count;
        // }

        // public function getmaincat_count()
        // {
        //     $counts = $this->db->query("SELECT cat_id,count(*) as counted FROM `gd_product` WHERE 1 GROUP by `cat_id`")
        //         ->result_array();

        //     $return = array();
        //     if (!empty($counts)) {
        //         foreach ($counts as $count) {
        //             $return[$count['cat_id']] = $count['counted'];
        //         }
        //     }
        //     return $return;
    }
    public function getcount_subproduct($id, $column)
    {
        // $where = array('status'=>'1','publish_status'=>'1');
        // $query = $this->db->get_where('product',$where);
        // $products = $query->result_array();
        // if(!empty($products)){
        //     $count = 0;
        //     foreach($products as $prod){
        //         $json = $prod["$column"];
        //         //echo "$column.$id";

        //         if(!empty($json) && $json != 'null'){                   
        //             $jsonarray = json_decode($json,true);
        //             if(in_array($id,$jsonarray)){
        //                 $count++;
        //                 break;
        //             }
        //         }
        //     }
        // }else{
        //     $count = 0;
        // }
        // //$count = $query->num_rows();
        // return $count;
        $count = 0;
        $newcounted = $this->db->query("SELECT * FROM `gd_product` WHERE `$column` LIKE '%\"$id\"%'")
            ->num_rows();
        //echo $this->db->last_query();     
        if ($newcounted != 0) {
            $count = $newcounted;
        }
        return $count;
    }

    public function save_availability($data)
    {

        $prod_list = $data['prod_id'];
        $locationid = json_encode($data['location_id']);
        if (!empty($prod_list)) {
            foreach ($prod_list as $prod_id) {
                $query = $this->db->get_where('product_detail', array('prod_id' => $prod_id));
                $count = $query->num_rows();
                if ($count > 0) {
                    // update
                    $status = $this->db->update('product_detail', array('location_id' => $locationid), array('prod_id' => $prod_id));
                } else {
                    // insert
                    $date = date('Y-m-d H:i:s');
                    $status = $this->db->insert('product_detail', array('location_id' => $locationid, 'added_on' => $date, 'prod_id' => $prod_id));
                }
            }
        }
        if ($status) {
            return true;
        } else {
            return false;
        }
    }

    public function update_availability($data)
    {
        $prod_list = $data['prod_id'];
        $locationid = $data['location_id'];
        if (!empty($prod_list)) {
            foreach ($prod_list as $prod_id) {
                $query = $this->db->get_where('product_detail', array('prod_id' => $prod_id));
                //$this->db->get_where('product_variant',array('pid' => $prod_id,'status'=>'1'));
                $count = $query->num_rows();
                $productdata = $this->db->get_where('product', array('id' => $prod_id))->row_array();
                if ($count > 0) {
                    // update
                    //$prevdata = $query->row_array();
                    //$prev_location = json_decode($prevdata['location_id']);
                    $new_location = array_unique($locationid);
                    $json_location = json_encode($new_location);
                    $status = $this->db->update('product_detail', array('location_id' => $json_location), array('prod_id' => $prod_id));
                    $this->db->distinct();
                    $this->db->select('location_id');
                    $this->db->from('product_variant');
                    $this->db->where(array('pid' => $prod_id, 'status' => '1'));
                    $query = $this->db->get();
                    $previous_location = array_column($query->result_array(), 'location_id');
                    /******** Attempt to delete from database *********/
                    $deletloc_id = array_diff($previous_location, $locationid);
                    $addloc_id = array_diff($locationid, $previous_location);
                    if (!empty($deletloc_id)) {
                        //print_r($deletloc_id);
                        $this->db->where(array('pid' => $prod_id));
                        $this->db->where_in('location_id', $deletloc_id);
                        $status = $this->db->update('product_variant', array('status' => '0'));
                        if ($status) {
                            // remove from stock
                            $this->db->where(array('pid' => $prod_id));
                            $this->db->where_in('location_id', $deletloc_id);
                            $this->db->update('admin_stock', array('status' => '0'));
                        }
                    }
                    if (!empty($addloc_id)) {
                        $this->db->select('*');
                        $this->db->from('product_variant');
                        $this->db->group_by('variant_id');
                        $this->db->where(array('pid' => $prod_id, 'status' => '1'));
                        $query = $this->db->get();
                        $variantlist_total = $query->result_array();
                        if (!empty($variantlist_total)) {
                            $variantlist = array_column($variantlist_total, 'variant_id');
                            // print_r($variantlist);
                            // print_r($addloc_id);
                        }
                        //echo $this->db->last_query();
                        foreach ($addloc_id as $loc_id) {
                            if (!empty($variantlist)) {
                                foreach ($variantlist as $vkey => $vlist) {
                                    // insert variant wise location id of the product;
                                    $status = $this->db->insert('product_variant', array(
                                        'pid' => $prod_id, 'variant_id' => $vlist, 'location_id' => $loc_id,
                                        'discount' => $variantlist_total[$vkey]['discount'], 'variant_price' => $variantlist_total[$vkey]['variant_price'],
                                        'variant_offerprice' => $variantlist_total[$vkey]['variant_offerprice'], 'variant_stock_qty' => 0, 'status' => '1'
                                    ));

                                    if ($status) {
                                        // add to stock
                                        $this->db->insert('admin_stock', array(
                                            'pid' => $prod_id, 'pcode' => $productdata['pcode'], 'variant_id' => $vlist,
                                            'location_id' => $loc_id, 'quant' => '0', 'unit' => '0', 'rate' => $variantlist_total[$vkey]['variant_offerprice'],
                                            'record_id' => $prod_id, 'table_name' => 'product', 'stock_type' => 'PREV', 'made_on' => date('Y-m-d H:i:s')
                                        ));
                                    }
                                }
                            } else {
                                $status = $this->db->insert('product_variant', array(
                                    'pid' => $prod_id, 'variant_id' => 1, 'location_id' => $loc_id,
                                    'discount' => 0, 'variant_price' => 0, 'variant_offerprice' => 0, 'variant_stock_qty' => 0, 'status' => '1'
                                ));
                                if ($status) {
                                    // add to stock
                                    $this->db->insert('admin_stock', array(
                                        'pid' => $prod_id, 'pcode' => $productdata['pcode'], 'variant_id' => 1,
                                        'location_id' => $loc_id, 'quant' => '0', 'unit' => '0', 'rate' => 0,
                                        'record_id' => $prod_id, 'table_name' => 'product', 'stock_type' => 'PREV', 'made_on' => date('Y-m-d H:i:s')
                                    ));
                                }
                            }
                        }
                    }

                    //die;

                    // if(!empty($locationid)){
                    //     $prod_variant = array();
                    //     foreach($locationid as $locateid){
                    //         $this->db->select('*');
                    //         $this->db->from('product_variant');
                    //         $this->db->group_by('variant_id');
                    //         $this->db->where(array('pid'=>$prod_id,'location_id'=>$locateid,'status'=>'1'));
                    //         $query = $this->db->get();
                    //         if($query->num_rows() != 0){
                    //             // don't do anything 
                    //         }else{

                    //         }
                    //     }
                    //     die;
                    // }
                }
                // else {
                //     // insert
                //     $date = date('Y-m-d H:i:s');
                //     $status = $this->db->insert('product_detail', array('location_id' => $locationid, 'added_on' => $date, 'prod_id' => $prod_id));
                // }
            }
        }
        if ($status) {
            return true;
        } else {
            return false;
        }
    }

    public function getall_desp($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.product_name');
        $this->db->from('product_detail as t1');
        $this->db->join('product as t2', 't1.prod_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        $despdata = $query->result_array();
        if (!empty($despdata)) {
            foreach ($despdata as $key => $d) {
                $location = $d['location_id'];
                $locationarray = json_decode($location);
                $location_name = array();
                $location_id = array();
                if (!empty($locationarray)) {
                    foreach ($locationarray as $l) {
                        $alllocation = $this->getall_location(array('t1.id' => $l, 't1.status' => '1'), 'single');
                        $location_name[] = $alllocation['name'];
                        //$location_id[] = $alllocation['id'];
                    }
                    //$despdata[$key]['location_id'] = $location_id;
                    $despdata[$key]['location_name'] = $location_name;
                }
            }
        }

        if ($type == 'all') {
            $return = $despdata;
        } else {
            if (isset($despdata[0])) {
                return $despdata[0];
            }
        }
        return $return;
    }

    public function myedit_array_merge($subcat_array, $flavor_array, $egger_array, $cat_id)
    {
        $return = array();
        if (!empty($subcat_array)) {
            foreach ($subcat_array as $key => $sarray) {
                $r[$key] = $sarray;
                if (!empty($flavor_array[$key])) {
                    foreach ($flavor_array[$key] as $farr) {
                        if (in_array('select_all', $flavor_array[$key])) {
                            $flavorlist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $cat_id, 't1.status' => '1', 't1.type' => 'flavor'), 'all');
                            if (!empty($flavorlist)) {
                                foreach ($flavorlist as $flav) {
                                    $r[$key][] = $flav['id'];
                                }
                            }
                        } else {
                            $r[$key][] = $farr;
                        }
                    }
                }

                if (!empty($egger_array[$key])) {
                    foreach ($egger_array[$key] as $earr) {
                        $r[$key][] = $earr;
                    }
                }
                $return = $r;
            }
        }
        return $return;
    }

    public function getall_productdata($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {


        $this->db->select('t1.*,t2.attr_value as attrval,t2.attr_price as mrp,t2.attr_offerprice as online_price,t2.attr_discount,t2.attr_stock_qty,t3.name as catname,t4.name as subcatname,t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name'); //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        $this->db->join('category as t3', 't1.cat_id = t3.id');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value AND t6.quant!=0');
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
            if (!empty($prod_data[0])) {
                $return = $prod_data[0];
            } else {
                $return = false;
            }
        }
        // $time2 = microtime(true);
        // echo $diftime = $time2-$time1; 
        return $return;
    }
    public function getall_productdataup($where = array(), $type = 'all', $filter_subcat = 0, $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {


        $this->db->select('t1.*,t2.attr_value as attrval,t2.attr_price as mrp,t2.attr_offerprice as online_price,t2.attr_discount,t2.attr_stock_qty,t4.name as subcatname,t5.name as lowcatname,t6.mrp ,t6.batch_no ,t6.rv,t6.profit,t6.pv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name'); //('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_value as stock_attr,t6.mrp ,t6.batch_no ,t6.bv,t6.online_price as online_price,t6.shop_id as stock_shop,t6.made_on as stock_entry,t6.gstrate as stock_gst,t6.tax,t6.quant as stock_qty,t7.name as shop_name,t8.image as product_image');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id AND t2.status=1');
        // $this->db->join('category as t3', 't1.cat_id = t3.id');
        $this->db->join('subcategory as t4', 't1.subcat_id = t4.id');
        $this->db->join('lowcategory as t5', 't1.lowcat_id = t5.id');
        $this->db->join('stock_detail as t6', 't1.id = t6.pid AND t2.attr_value=t6.attr_value AND t6.quant!=0');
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
            if (!empty($prod_data[0])) {
                $return = $prod_data[0];
            } else {
                $return = false;
            }
        }
        // $time2 = microtime(true);
        // echo $diftime = $time2-$time1; 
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
            if (!empty($prod_data[0])) {
                $return = $prod_data[0];
            } else {
                $return = false;
            }
        }
        // $time2 = microtime(true);
        // echo $diftime = $time2-$time1; 
        return $return;
    }
    public function getall_productforlist($where = array(), $type = 'all', $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {
        //$time1 = microtime(true);
        $this->db->select('t1.*,t2.name as catname,t3.name as subcatname,t4.name as lowcatname,t5.attr_stock_qty, t5.attr_value as price_attrvalue,t5.attr_price as attr_pricevalue,t5.attr_discount,t5.attr_offerprice as attr_offerpricevalue,t5.attr_primary,t5.avail_status,t6.name as shop_name');
        $this->db->from('product as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->join('subcategory as t3', 't1.subcat_id = t3.id');
        $this->db->join('lowcategory as t4', 't1.lowcat_id = t4.id');
        $this->db->join('product_detail as t5', 't1.id = t5.prod_id and t5.status = 1');
        $this->db->join('shopdetail as t6', 't1.shop_id = t6.id');
        // $this->db->join('productimage as t7', 't1.id = t7.prod_id');        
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
        //echo $this->db->last_query();die;
        $prod_data = $query->result_array();

        if ($type == 'all') {

            $return = $prod_data;
        } else {
            $return = $prod_data[0];
        }

        return $return;
    }
    public function getall_productforlistup($where = array(), $type = 'all', $order_by = array(), $group_by = array(), $limit = '', $like = array())
    {
        //$time1 = microtime(true);
        $this->db->select('t1.*,t3.name as subcatname,t4.name as lowcatname,t5.attr_stock_qty, t5.attr_value as price_attrvalue,t5.attr_price as attr_pricevalue,t5.attr_discount,t5.attr_offerprice as attr_offerpricevalue,t5.attr_primary,t5.avail_status,t6.name as shop_name');
        $this->db->from('product as t1');
        // $this->db->join('category as t2', 't1.cat_id = t2.id'); 
        $this->db->join('subcategory as t3', 't1.subcat_id = t3.id');
        $this->db->join('lowcategory as t4', 't1.lowcat_id = t4.id');
        $this->db->join('product_detail as t5', 't1.id = t5.prod_id and t5.status = 1');
        $this->db->join('shopdetail as t6', 't1.shop_id = t6.id');
        // $this->db->join('productimage as t7', 't1.id = t7.prod_id');        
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
        //echo $this->db->last_query();die;
        $prod_data = $query->result_array();

        if ($type == 'all') {

            $return = $prod_data;
        } else {
            $return = $prod_data[0];
        }

        return $return;
    }
    public function getall_productreview($where)
    {
        $this->db->select('t1.*,t2.id as product_id,t2.product_name,t2.path,t2.publish_status,t2.status');
        $this->db->from('rating as t1');
        $this->db->join('product as t2', 't1.product_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        $productreview = $query->result_array();
        return $productreview;
    }
    public function update_pmodestatus($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('paymentmethod', array('active_status' => '1'), array('id' => $pid));
            //$this->db->update('product_detail',array('status'=>'1'),array('prod_id'=>$pid,'status'=>'0'));
            //$this->db->update('product', array('publish_status' => '1'), array('parent' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('paymentmethod', array('active_status' => '0'), array('id' => $pid));
            //$this->db->update('product_detail',array('status'=>'0'),array('prod_id'=>$pid,'status'=>'1'));
            //$this->db->update('product', array('publish_status' => '0'), array('parent' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function update_publish_product($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('product', array('publish_status' => '1'), array('id' => $pid, 'status' => '1'));
            //$this->db->update('product_detail',array('status'=>'1'),array('prod_id'=>$pid,'status'=>'0'));
            //$this->db->update('product', array('publish_status' => '1'), array('parent' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('product', array('publish_status' => '0'), array('id' => $pid, 'status' => '1'));
            //$this->db->update('product_detail',array('status'=>'0'),array('prod_id'=>$pid,'status'=>'1'));
            //$this->db->update('product', array('publish_status' => '0'), array('parent' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }
    public function update_publish_productbestsell($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('product', array('bstselling_status' => '1', 'bs_adddate' => date('Y-m-d H:i:s')), array('id' => $pid, 'status' => '1'));
            //$this->db->update('product_detail',array('status'=>'1'),array('prod_id'=>$pid,'status'=>'0'));
            //$this->db->update('product', array('publish_status' => '1'), array('parent' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('product', array('bstselling_status' => '0'), array('id' => $pid, 'status' => '1'));
            //$this->db->update('product_detail',array('status'=>'0'),array('prod_id'=>$pid,'status'=>'1'));
            //$this->db->update('product', array('publish_status' => '0'), array('parent' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    // public function getall_productvariant($where=array(),$type='all'){

    //     $variantdata = array();
    //     $productdata = $this->getall_productdata($where,'single');
    //     $variantdata[] = $productdata;
    //     //print_r($productdata);
    //     if($productdata['parent'] !=0){
    //         $query = $this->db->get_where('product',array('parent'=>$productdata['parent'],'status'=>'1'));
    //         if($query->num_rows() !=0){
    //             // more variant is present
    //             $varaintlist = $query->result_array();
    //             if(!empty($varaintlist)){
    //                 foreach($varaintlist as $varier){
    //                     if($where['md5(t1.id)'] != md5($varier['id'])){
    //                         $variantdata[] = $this->getall_productdata(array('t1.status'=>'1','t1.id'=>$varier['id']),'single');
    //                     }
    //                 }
    //             }
    //         }
    //         $variantdata[] = $this->getall_productdata(array('t1.id'=>$productdata['parent'],'t1.status'=>'1','t1.publish_status'=>'1'),'single');
    //     }else{
    //         $query = $this->db->get_where('product',array('md5(parent)'=>$where['md5(t1.id)'],'status'=>'1'));
    //         if($query->num_rows() != 0){
    //             //echo "variant is present";
    //             $varaintlist = $query->result_array();
    //             //print_r($varaintlist);
    //             if(!empty($varaintlist)){
    //                 foreach($varaintlist as $varier){
    //                     if($where['md5(t1.id)'] != md5($varier['id'])){
    //                         $variantdata[] = $this->getall_productdata(array('t1.status'=>'1','t1.id'=>$varier['id']),'single');
    //                     }
    //                 }
    //             }
    //         }
    //     }

    //     return $variantdata;
    // }
    public function getall_product_detail($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('product_detail', $where);
        //echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_stockdetail($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('stock_detail', $where);

        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    // $filter_subcat = 0, $order_by = array(), $group_by = array(), $limit = '', $like = array()
    public function getall_productvariant($where = array(), $type = 'all')
    {

        // $this->db->select('t1.id,t4.prod_id,t4.att_discount,t4.attr_price,t4.attr_offerprice,t4.shop_id as shop,t4.id as prodtable_id');
        // $this->db->from('product as t1');  
        // $this->db->join('product_detail as t4', 't1.id = t4.prod_id and t4.status = 1', 'left');
        // $this->db->where($where);
        // $this->db->order_by('t4.attr_price','asc');
        // return $this->db->last_query();
        // $variant_data = $this->db->get()->row_array();

        $qry = "SELECT `t1`.*, `t2`.`name` as `catname`, `t3`.`name` as `subcatname`, `t4`.`name` as `lowcatname`, `t5`.`attr_stock_qty` as `attr_stock_qty`, `t5`.`attr_value` as `price_attrvalue`, `t5`.`attr_price` as `attr_pricevalue`, `t5`.`attr_discount`, `t5`.`attr_offerprice` as `attr_offerpricevalue`, `t5`.`attr_profit`, `t5`.`attr_rv`, `t5`.`attr_pv`, `t5`.`attr_primary`, `t5`.`avail_status`, `t5`.`barcode`, `t5`.`barcode_img`, `t6`.`name` as `shop_name` FROM `sm_product` as `t1` JOIN `sm_category` as `t2` ON `t1`.`cat_id` = `t2`.`id` JOIN `sm_subcategory` as `t3` ON `t1`.`subcat_id` = `t3`.`id` JOIN `sm_lowcategory` as `t4` ON `t1`.`lowcat_id` = `t4`.`id` JOIN `sm_product_detail` as `t5` ON `t1`.`id` = `t5`.`prod_id` AND `t5`.`status`=1 JOIN `sm_shopdetail` as `t6` ON `t1`.`shop_id` = `t6`.`id` WHERE `t1`.`status` = '1' AND `t1`.`publish_status` = '1' AND `t1`.`cat_id` = '2' AND `t4`.`status` = '1' GROUP BY `t1`.`id` ORDER BY `t5`.`attr_offerprice` DESC";
        $query = $this->db->query($qry);
        $variant_data = $query->result_array();
        // echo PRE;
        // print_r($variant_data);die;
        $return = array();
        if (!empty($variant_data)) {
            foreach ($variant_data as $variant) {
                if (isset($return[$variant['id']])) {
                    $return[$variant['id']][$variant['id']] = $variant['product_name'];
                } else {
                    $return[$variant['id']][$variant['id']] = $variant['product_name'];
                }
            }
        }
        // echo PRE;print_r($return);die;    
        return $return;
    }

    public function getall_relatedproduct($sqlwhere = array(), $loopwhere = array(), $order = array(), $limit = 4, $type = 'all')
    {

        $this->db->select('t1.*,t2.name as catname,t3.desp');
        $this->db->from('product as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->join('product_detail as t3', 't1.id = t3.prod_id', 'left');
        $this->db->order_by($order[0], $order[1]);
        $this->db->limit($limit);
        $this->db->where($sqlwhere);
        $query = $this->db->get();
        echo $this->db->last_query();
        if (empty($loopwhere)) {
            if ($type == 'all') {
                $productdata = $query->result_array();
            } else {
                $productdata = $query->row_array();
            }
        } else {
            $prodata = $query->result_array();
            $productdata = array();
            foreach ($prodata as $onedata) {
                $subcat = $onedata['subcat_id'];
                $json_array_subcat = json_decode($subcat, true);
                if ($loopwhere['subcat_id'] != 0 && in_array($loopwhere['subcat_id'], $json_array_subcat)) {
                    $productdata[] = $onedata;
                }
            }
        }
        return $productdata;
    }

    // public function getall_relatedproduct($loopwhere = array(), $order_by=array(), $limit = 4)
    // {

    //     $catid = $loopwhere['cat_id'];
    //     $subcatid = $loopwhere['subcat_id'];
    //     $notpid = $loopwhere['not_pid'];
    //     $return_product = array();
    //     $productdata = $this->getall_productdata(array('t1.status' => '1', 't1.publish_status' => '1', 't1.cat_id' => $catid, 't1.parent' => '0'), 'all', '', $order_by, array('t1.id'));
    //     if (!empty($productdata)) {
    //         foreach ($productdata as $pdata) {
    //             $json_array = json_decode($pdata['subcat_id']);
    //             if ($pdata['id'] != $notpid) {
    //                 if (in_array($subcatid, $json_array)) {
    //                     $return_product[] = $pdata;
    //                 }
    //             }
    //         }
    //     }
    //     return $return_product;
    // }
    public function get_productdescription($where = array())
    {

        $this->db->select('t1.*,t2.*,t3.*');
        $this->db->from('product as t1');
        $this->db->join('product_detail as t2', 't1.id = t2.prod_id');
        $this->db->join('product_variant as t3', 't1.id = t3.pid', 'left');
        $this->db->where($where);
        $query = $this->db->get();
        $return  = $query->row_array();
        return $return;
    }
    public function get_productdata($where = array(), $type = 'all')
    {
        $query = $this->db->order_by('id', 'DESC')->get_where('product', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return  = $query->row_array();
        }
        return $return;
    }

    public function get_variant($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('product_variant', $where);
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return  = $query->row_array();
        }
        return $return;
    }

    public function getproduct_options($where = array())
    {
        $productdata = $this->get_productdata($where, 'single');
        $flavor_option_array = array('' => 'Select Flavor');
        $size_option_array = array('' => 'Select size');
        $color_option_array = array('' => 'Select color');
        $finalarray = array();
        if (!empty($productdata)) {
            $flavor_ids = $productdata['flavor_id'];
            $size_ids = $productdata['size_id'];
            $color_ids = $productdata['color_id'];
            $flavor_json = json_decode($flavor_ids, true);
            $size_json = json_decode($size_ids, true);
            $color_json = json_decode($color_ids, true);
            if (!empty($flavor_json)) {
                foreach ($flavor_json as $fj) {
                    $flavordata = $this->getall_subcategory(array('t1.id' => $fj), 'single');
                    $flavor_option_array[$fj] = $flavordata['name'];
                }
                $finalarray['flavoroption'] = $flavor_option_array;
            }
            if (!empty($size_json)) {
                foreach ($size_json as $sj) {
                    $sizedata = $this->getall_size(array('t1.id' => $sj), 'single');
                    $size_option_array[$sj] = $sizedata['name'];
                }
                $finalarray['sizeoption'] = $size_option_array;
            }
            if (!empty($color_json)) {
                foreach ($color_json as $cj) {
                    $colordata = $this->getall_color(array('t1.id' => $cj), 'single');
                    $color_option_array[$cj] = $colordata['name'];
                }
                $finalarray['coloroption'] = $color_option_array;
            }
        }
        return $finalarray;
    }

    public function checkcustomer_login()
    {
        $userid = $this->session->userdata('cuserid_web');
        $role = $this->session->userdata('role_web');
        // print_r($_SESSION);die;

        if (!empty($userid) && !empty($role) && $role == 2) {
            //echo "// customer logged in"; 
            return true;
        } else {
            //echo "// not a customer";
            return false;
        }
    }

    public function save_tocart_insession($postdata)
    {

        $selected_date_time = $postdata['selected_date'];
        $datetimearray = explode(' ', $selected_date_time);
        $finaldatetime = "$datetimearray[1] $datetimearray[2] $datetimearray[3] $datetimearray[4]";
        $selected_date = date('Y-m-d', strtotime($finaldatetime));


        $pid = $postdata['pid'];
        $delivery_date = $selected_date;

        $message = $postdata['message'];
        $quantity = $postdata['quantity'];
        if (!empty($postdata['addonmenu'])) {
            $addonmenu = json_encode($postdata['addonmenu']);
        } else {
            $addonmenu = '';
        }
        $pincode = $postdata['pincode'];
        $addedon_date = date('Y-m-d H:i:s');

        $insertarray = array(
            'pid' => $pid, 'ptable' => 'product', 'slot_id' => $postdata['slot_id'], 'slot_name' => $postdata['selected_slot'], 'delivery_rate' => $postdata['slot_price'],
            'time_name' => $postdata['selected_name'], 'time_id' => $postdata['selected_time'], 'delivery_date' => $delivery_date, 'message' => $message, 'quantity' => $quantity,
            'addonmenu_id' => $addonmenu, 'pincode' => $pincode, 'added_on' => $addedon_date, 'flavor_id' => $postdata['flavor_id'], 'size_id' => $postdata['size_id'], 'color_id' => $postdata['color_id']
        );

        $cartsession = $this->session->userdata('cart_session');
        if (!empty($cartsession)) {
            // already present session
            $total_in_cart = count($cartsession);
            $cartsession[] = $insertarray;
            $this->session->set_userdata('cart_session', $cartsession);
            $this->session->set_userdata('cart_addon_id', $total_in_cart);
        } else {
            // need to create new 
            $cart = array();
            $cart[] = $insertarray;
            $this->session->set_userdata('cart_session', $cart);
            $this->session->set_userdata('cart_addon_id', 0);
        }
        $return = array();

        $final_cartsession = $this->session->userdata('cart_session');
        if (!empty($final_cartsession)) {
            $return['status'] = true;
            //$return['count'] = count($final_cartsession);
        } else {
            $return['status'] = false;
            //$return['count'] = 0;
        }
        return $return;
    }

    public function save_tocart_indb($postdata)
    {

        $selected_date_time = $postdata['selected_date'];
        $datetimearray = explode(' ', $selected_date_time);
        $finaldatetime = "$datetimearray[1] $datetimearray[2] $datetimearray[3] $datetimearray[4]";
        $selected_date = date('Y-m-d', strtotime($finaldatetime));

        $return = array();
        $pid = $postdata['pid'];
        $delivery_date = $selected_date;

        $message = $postdata['message'];
        $quantity = $postdata['quantity'];
        if (!empty($postdata['addonmenu'])) {
            $addonmenu = json_encode($postdata['addonmenu']);
        } else {
            $addonmenu = '';
        }
        $pincode = $postdata['pincode'];
        $addedon_date = date('Y-m-d H:i:s');
        $cust_id = $this->session->userdata('cuserid');

        if (!empty($postdata['size_id'])) {
            $size_id = $postdata['size_id'];
        } else {
            $size_id = '';
        }
        if (!empty($postdata['color_id'])) {
            $color_id = $postdata['color_id'];
        } else {
            $color_id = '';
        }

        $insertarray = array(
            'pid' => $pid, 'ptable' => 'product', 'cust_id' => $cust_id, 'slot_id' => $postdata['slot_id'], 'slot_name' => $postdata['selected_slot'], 'delivery_rate' => $postdata['slot_price'],
            'time_name' => $postdata['selected_name'], 'time_id' => $postdata['selected_time'], 'delivery_date' => $delivery_date, 'message' => $message, 'quantity' => $quantity,
            'addonmenu_id' => $addonmenu, 'pincode' => $pincode, 'added_on' => $addedon_date, 'flavor_id' => $postdata['flavor_id'], 'size_id' => $size_id, 'color_id' => $color_id
        );

        $status = $this->db->insert('cart', $insertarray);

        $insertid = $this->db->insert_id();
        $this->session->set_userdata('cart_addon_id', $insertid);
        if ($status == true) {
            $return['status'] = true;
        } else {
            $return['status'] = false;
        }
        return $return;
    }

    public function save_buynow_insession($postdata)
    {

        $selected_date_time = $postdata['selected_date'];
        $datetimearray = explode(' ', $selected_date_time);
        $finaldatetime = "$datetimearray[1] $datetimearray[2] $datetimearray[3] $datetimearray[4]";
        $selected_date = date('Y-m-d', strtotime($finaldatetime));


        $pid = $postdata['pid'];
        $delivery_date = $selected_date;

        $message = $postdata['message'];
        $quantity = $postdata['quantity'];
        if (!empty($postdata['addonmenu'])) {
            $addonmenu = json_encode($postdata['addonmenu']);
        } else {
            $addonmenu = '';
        }
        $pincode = $postdata['pincode'];
        $addedon_date = date('Y-m-d H:i:s');
        if (!empty($postdata['size_id'])) {
            $size_id = $postdata['size_id'];
        } else {
            $size_id = '';
        }
        if (!empty($postdata['color_id'])) {
            $color_id = $postdata['color_id'];
        } else {
            $color_id = '';
        }

        $insertarray = array(
            'pid' => $pid, 'ptable' => 'product', 'slot_id' => $postdata['slot_id'], 'slot_name' => $postdata['selected_slot'], 'delivery_rate' => $postdata['slot_price'],
            'time_name' => $postdata['selected_name'], 'time_id' => $postdata['selected_time'], 'delivery_date' => $delivery_date, 'message' => $message, 'quantity' => $quantity,
            'addonmenu_id' => $addonmenu, 'pincode' => $pincode, 'added_on' => $addedon_date, 'flavor_id' => $postdata['flavor_id'], 'size_id' => $size_id, 'color_id' => $color_id
        );

        //$buynow_session = $this->session->userdata('buynow_session');
        $this->session->set_userdata('buynow_session', $insertarray);

        $final_cartsession = $this->session->userdata('buynow_session');
        if (!empty($final_cartsession)) {
            $return['status'] = true;
        } else {
            $return['status'] = false;
        }
        return $return;
    }

    public function save_buynow_indb($postdata)
    {

        $selected_date_time = $postdata['selected_date'];
        $datetimearray = explode(' ', $selected_date_time);
        $finaldatetime = "$datetimearray[1] $datetimearray[2] $datetimearray[3] $datetimearray[4]";
        $selected_date = date('Y-m-d', strtotime($finaldatetime));

        $return = array();
        $pid = $postdata['pid'];
        $delivery_date = $selected_date;

        $message = $postdata['message'];
        $quantity = $postdata['quantity'];
        if (!empty($postdata['addonmenu'])) {
            $addonmenu = json_encode($postdata['addonmenu']);
        } else {
            $addonmenu = '';
        }
        $pincode = $postdata['pincode'];
        $addedon_date = date('Y-m-d H:i:s');
        $cust_id = $this->session->userdata('cuserid');
        if (!empty($postdata['size_id'])) {
            $size_id = $postdata['size_id'];
        } else {
            $size_id = '';
        }
        if (!empty($postdata['color_id'])) {
            $color_id = $postdata['color_id'];
        } else {
            $color_id = '';
        }

        $insertarray = array(
            'pid' => $pid, 'ptable' => 'product', 'cust_id' => $cust_id, 'slot_id' => $postdata['slot_id'], 'slot_name' => $postdata['selected_slot'], 'delivery_rate' => $postdata['slot_price'],
            'time_name' => $postdata['selected_name'], 'time_id' => $postdata['selected_time'], 'delivery_date' => $delivery_date, 'message' => $message, 'quantity' => $quantity,
            'addonmenu_id' => $addonmenu, 'pincode' => $pincode, 'added_on' => $addedon_date, 'flavor_id' => $postdata['flavor_id'], 'size_id' => $size_id, 'color_id' => $color_id
        );

        $status = $this->db->insert('cart', $insertarray);
        $insertid = $this->db->insert_id();
        $this->session->set_userdata('cart_addon_id', $insertid);
        if ($status) {
            $return['status'] = true;
        } else {
            $return['status'] = false;
        }
        return $return;
    }

    public function count_itemincart()
    {
        $status = $this->checkcustomer_login();
        $cart_count = 0;
        if ($status) {
            // user is login
            // count from database
            $cust_id = $this->session->userdata('cuserid');
            $query = $this->db->get_where('cart', array('cust_id' => $cust_id, 'status' => '1'));
            $cart_count = $query->num_rows();
        } else {
            // user not logged in 
            // count from session
            $final_cartsession = $this->session->userdata('cart_session');
            if (!empty($final_cartsession)) {
                $cart_count = count($final_cartsession);
            } else {
                $cart_count = 0;
            }
        }
        return $cart_count;
    }

    public function save_addons($data)
    {

        $added_on = date('Y-m-d H:i:s');
        $pcode = 'ADON-' . random_string('numeric', 8);
        $data['pcode'] = $pcode;
        $data['added_on'] = $added_on;
        $return = $this->db->insert('addon_product', $data);
        if ($return == true) {
            // add product to cart
            $insertid = $this->db->insert_id();
            $date = date('Y-m-d H:i:s');
            $cartinsert_status = $this->db->insert('admin_stock', array('pid' => $insertid, 'pcode' => $pcode, 'quant' => $data['stock_qty'], 'rate' => $data['price'], 'record_id' => $insertid, 'table_name' => 'addon_product', 'stock_type' => 'PREV', 'made_on' => $date));
            if ($cartinsert_status) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function update_addons($data)
    {
        $editid = $data['editid'];
        unset($data['editid']);
        $added_on = date('Y-m-d H:i:s');
        //$pcode = 'ADON-'.random_string('numeric',8);
        //$data['pcode'] = $pcode;
        $data['added_on'] = $added_on;
        $data['publish_status'] = 0;
        $return = $this->db->update('addon_product', $data, array('id' => $editid));
        if ($return == true) {
            // add product to cart
            //$insertid = $this->db->insert_id();
            $date = date('Y-m-d H:i:s');
            $cartinsert_status = $this->db->update('admin_stock', array('quant' => $data['stock_qty'], 'rate' => $data['price'], 'stock_type' => 'PREV', 'made_on' => $date), array('record_id' => $editid, 'table_name' => 'addon_product'));
            if ($cartinsert_status) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function getall_addons_productdata($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as catname');
        $this->db->from('addon_product as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function update_publish_addons_product($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('addon_product', array('publish_status' => '1'), array('id' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('addon_product', array('publish_status' => '0'), array('id' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function save_slot($data)
    {

        $date = date('Y-m-d H:i:s');
        $data['added_on'] = $date;
        $return = $this->db->insert('delivery_slot', $data);
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function update_slot($data)
    {
        $editid = $data['editid'];
        unset($data['editid']);
        $date = date('Y-m-d H:i:s');
        $data['added_on'] = $date;
        $data['publish_status'] = 0;
        $return = $this->db->update('delivery_slot', $data, array('id' => $editid));
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function getall_slot($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as catname');
        $this->db->from('delivery_slot as t1');
        $this->db->join('location as t2', 't1.location_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function update_publish_slot($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('delivery_slot', array('publish_status' => '1'), array('id' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('delivery_slot', array('publish_status' => '0'), array('id' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function save_deliverytime($data)
    {

        $f1 = $data['time_from']['0'];
        $f2 = $data['time_from']['1'];

        $t1 = $data['time_to']['0'];
        $t2 = $data['time_to']['1'];
        $time_from = "$f1:$f2";
        $time_to = "$t1:$t2";
        unset($data['time_from'], $data['time_to']);
        $data['time_from'] = $time_from;
        $data['time_to'] = $time_to;
        $data['name'] = "$time_from - $time_to";
        $date = date('Y-m-d H:i:s');
        $data['added_on'] = $date;
        $return = $this->db->insert('delivery_time', $data);
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function update_deliverytime($data)
    {
        $editid = $data['editid'];
        unset($data['editid']);
        $f1 = $data['time_from']['0'];
        $f2 = $data['time_from']['1'];

        $t1 = $data['time_to']['0'];
        $t2 = $data['time_to']['1'];
        $time_from = "$f1:$f2";
        $time_to = "$t1:$t2";
        unset($data['time_from'], $data['time_to']);
        $data['time_from'] = $time_from;
        $data['time_to'] = $time_to;
        $data['name'] = "$time_from - $time_to";
        $date = date('Y-m-d H:i:s');
        $data['added_on'] = $date;
        $data['publish_status'] = 0;
        $return = $this->db->update('delivery_time', $data, array('id' => $editid));
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function getall_deliverytime($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as catname,t3.name as slotname,t3.slot_price as slotprice,t3.slot_type as slottype');
        $this->db->from('delivery_time as t1');
        $this->db->join('location as t2', 't1.location_id = t2.id');
        $this->db->join('delivery_slot as t3', 't1.slot_id = t3.id');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function update_publish_time($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('delivery_time', array('publish_status' => '1'), array('id' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('delivery_time', array('publish_status' => '0'), array('id' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function save_productdetail($data)
    {
        // echo PRE;print_r($data);die;
        $pid = $data['pid'];
        unset($data['pid']);
        $date = date('Y-m-d H:i:s');
        $status = $this->db->update('product', $data, array('id' => $pid));
        // echo $this->db->last_query();die;
        if ($status) {
            return true;
        } else {
            return false;
        }
    }

    public function check_detailpresent($prodid)
    {
        $query = $this->db->get_where('product_detail', array('prod_id' => $prodid, 'status' => '1'));
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getall_zones($where = array(), $type = 'all')
    {
        $this->db->select('t1.*');
        $this->db->from('delivery_zone as t1');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function save_zone($data)
    {
        $date = date('Y-m-d H:i:s');
        $data['added_on'] = $date;
        $return = $this->db->insert('delivery_zone', $data);
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function update_zone($data)
    {
        $editid = $data['editid'];
        unset($data['editid']);
        $date = date('Y-m-d H:i:s');
        $data['added_on'] = $date;
        $data['publish_status'] = 0;
        $return = $this->db->update('delivery_zone', $data, array('id' => $editid));
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function update_publish_zone($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $status = $this->db->update('delivery_zone', array('publish_status' => '1'), array('id' => $pid, 'status' => '1'));
        } else {
            // want to unpublish
            $status = $this->db->update('delivery_zone', array('publish_status' => '0'), array('id' => $pid, 'status' => '1'));
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function save_size($postdata)
    {
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $return = $this->db->insert('size', $postdata);
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function getall_size($where = array(), $type = 'all')
    {

        $this->db->select('t1.*,t2.name as catname');
        $this->db->from('size as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function update_size($postdata)
    {
        $editid = $postdata['edit_id'];
        unset($postdata['edit_id']);
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $return = $this->db->update('size', $postdata, array('id' => $editid));
        if ($return) {
            return true;
        } else {
            return false;
        }
    }

    public function save_color($postdata)
    {

        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        // $sizearray = $postdata['size'];
        // $pricearray = $postdata['price'];
        // unset($postdata['size'], $postdata['price']);
        // $price_sizearray = array();
        // if (!empty($sizearray)) {
        //     foreach ($sizearray as $key => $sizes) {
        //         if (!empty($pricearray[$key])) {
        //             $price_sizearray[$sizes] = number_format((float)$pricearray[$key], 2);
        //         }
        //     }
        // }
        // if (!empty($price_sizearray)) {
        // $jsonarray = json_encode($price_sizearray);
        // $postdata['size_price'] = $jsonarray;
        //print_r($postdata);die;
        // echo PRE;print_r($postdata);die;
        $return = $this->db->insert('color', $postdata);
        if ($return) {
            return true;
        } else {
            return false;
        }
        // } else {
        //     return false;
        // }
    }

    public function getall_color($where = array(), $type = 'all')
    {

        $this->db->select('t1.*,t2.name as catname');
        $this->db->from('color as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function update_color($postdata)
    {
        $editid = $postdata['edit_id'];
        unset($postdata['edit_id']);
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $sizearray = $postdata['size'];
        $pricearray = $postdata['price'];
        unset($postdata['size'], $postdata['price']);
        $price_sizearray = array();
        if (!empty($sizearray)) {
            foreach ($sizearray as $key => $sizes) {
                if (!empty($pricearray[$key])) {
                    $price_sizearray[$sizes] = $pricearray[$key];
                }
            }
        }
        if (!empty($price_sizearray)) {
            $jsonarray = json_encode($price_sizearray);
            $postdata['size_price'] = $jsonarray;
            $return = $this->db->update('color', $postdata, array('id' => $editid));
            if ($return) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function getall_addonmenu($where = array(), $type = 'all')
    {

        $this->db->select('t1.*,t2.name as catname');
        $this->db->from('addonmenu as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function get_colorimage($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.product_name as productname,t3.name as colorname');
        $this->db->from('colorimage as t1');
        $this->db->join('product as t2', 't1.prod_id = t2.id');
        $this->db->join('color as t3', 't1.color_id = t3.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function save_addonmenu($postdata)
    {
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $sizearray = $postdata['size'];
        $pricearray = $postdata['price'];
        unset($postdata['size'], $postdata['price']);
        $price_sizearray = array();
        if (!empty($sizearray)) {
            foreach ($sizearray as $key => $sizes) {
                if (!empty($pricearray[$key])) {
                    $price_sizearray[$sizes] = number_format((float)$pricearray[$key], 2);
                }
            }
        }
        if (!empty($price_sizearray)) {
            $jsonarray = json_encode($price_sizearray);
            $postdata['size_price'] = $jsonarray;
            $return = $this->db->insert('addonmenu', $postdata);
            if ($return) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function update_addonmenu($postdata)
    {
        $editid = $postdata['edit_id'];
        unset($postdata['edit_id']);
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $sizearray = $postdata['size'];
        $pricearray = $postdata['price'];
        unset($postdata['size'], $postdata['price']);
        $price_sizearray = array();
        if (!empty($sizearray)) {
            foreach ($sizearray as $key => $sizes) {
                if (!empty($pricearray[$key])) {
                    $price_sizearray[$sizes] = $pricearray[$key];
                }
            }
        }
        if (!empty($price_sizearray)) {
            $jsonarray = json_encode($price_sizearray);
            $postdata['size_price'] = $jsonarray;
            $return = $this->db->update('addonmenu', $postdata, array('id' => $editid));
            if ($return) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function getall_customerdata($where = array(), $type = 'all')
    {

        $this->db->select('t1.*,t2.name,t2.email,t2.mobile_no,t2.image_path,t2.referal_code');
        $this->db->from('customer_login as t1');
        $this->db->join('customer_detail as t2', 't1.detail_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        // echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function getall_customer_address($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name');
        $this->db->from('customer_address as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->where($where);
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
    public function getall_customer_addressweb($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name,t2.mobile_no,t3.name as state_name,t4.name as district_name');
        $this->db->from('customer_address as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->join('area as t3', 't1.state = t3.id');
        $this->db->join('area as t4', 't1.district = t4.id');
        $this->db->where($where);
        $this->db->limit(3);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    // $area=$this->db->query("SELECT t1.name AS state, t2.name AS district FROM sm_area t1, sm_area t2 WHERE t1.id=$list[delivery_state] AND t2.id=$list[delivery_district]")->row_array();
    public function getall_orderdata($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as custname,t2.mobile_no as custmobile,t2.email as custemail,t2.member,t2.member_id,t3.name as shopname,t3.mobile as shop_mobile,t3.email as shop_email,t3.gst_no as shop_gstno,t3.branch as bank_branch,t3.ifsc as bank_ifsc,t3.acc_no as bank_acc,t3.acc_name as bank_accname,t3.shop_address,t3.pincode as shop_pincode,t3.state_id,t3.district_id');
        $this->db->from('order as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->join('shopdetail as t3', 't1.shop_id = t3.id');
        // $this->db->join('banks as t4', 't3.bank_id = t4.id');
        // $this->db->join('area as t5', 't3.state_id = t5.id');
        // $this->db->join('area as t6', 't3.district_id = t6.id');
        // $this->db->join('area as t7', 't1.delivery_state = t7.id');
        // $this->db->join('area as t8', 't1.delivery_district = t8.id');
        // $this->db->join('area as t9', 't3.state_id = t9.id');
        // $this->db->join('area as t10', 't1.delivery_state = t10.id');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();
        // echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_deliverylist($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as custname,t2.mobile_no as custmobile,t2.email as custemail,t2.member,t2.member_id,t3.name as shopname,t3.mobile as shop_mobile,t3.email as shop_email,t3.gst_no as shop_gstno,t3.branch as bank_branch,t3.ifsc as bank_ifsc,t3.acc_no as bank_acc,t3.acc_name as bank_accname,t3.shop_address,t3.pincode as shop_pincode,t3.state_id,t3.district_id,t4.name as bank_name,t5.name as shop_state,t6.name as shop_district,t7.name as cust_state,t8.name as cust_district,t9.state_code as s_statecode,t10.state_code as c_statecode,t11.id as deliveryid,t11.delivery_id,t11.delivery_status as deliver_status,t12.id as staffid,t12.name as deliveryname,t12.gender as deliverygender,t12.mobile as deliverymobile,t12.email as deliveryemail');
        $this->db->from('order as t1');
        $this->db->join('customer_detail as t2', 't1.cust_id = t2.id');
        $this->db->join('shopdetail as t3', 't1.shop_id = t3.id');
        $this->db->join('banks as t4', 't3.bank_id = t4.id');
        $this->db->join('area as t5', 't3.state_id = t5.id');
        $this->db->join('area as t6', 't3.district_id = t6.id');
        $this->db->join('area as t7', 't1.delivery_state = t7.id');
        $this->db->join('area as t8', 't1.delivery_district = t8.id');
        $this->db->join('area as t9', 't3.state_id = t9.id');
        $this->db->join('area as t10', 't1.delivery_state = t10.id');
        $this->db->join('delivery as t11', 't1.id = t11.order_id');
        $this->db->join('staff as t12', 't12.id = t11.delivery_id');
        $this->db->where($where);
        $query = $this->db->get();
        //    echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }


    public function getall_orderdata_detail($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.product_name as productname,t2.gst_rate');
        $this->db->from('order_product as t1');
        $this->db->join('product as t2', 't1.pid = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function current_delivery($where = array(), $type = 'all')
    {
        $this->db->select('t1.*, t2.id,t2.name');
        $this->db->from('delivery as t1');
        $this->db->join('staff as t2', 't1.delivery_id = t2.id');
        $this->db->where($where);
        $query = $this->db->get();
        // echo $this->db->last_query();die;
        $return =  $query->row_array();
        return $return;
    }
    public function getfilter_orderdata_detail($where, $type = 'all')

    {
        $this->db->select('t1.*,t2.product_name as productname');
        $this->db->from('order_product as t1');
        $this->db->join('product as t2', 't1.pid = t2.id');
        $this->db->where($where);

        $query = $this->db->get();

        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function edit_orderdetail($data)
    {
        //echo PRE; print_r($data);die;
        $order_id = $data['order_id'];
        $p_pid = $data['p_pid'];
        $add_qty = $data['add_qty'];
        if ($data['remove'] == 1) {
            $sql = $this->db->update('order_product', array('status' => '0'), array('order_id' => $order_id, 'pid' => $p_pid));
        }
        if (!empty($add_qty)) {
            $sql1 = $this->db->update('order_product', array('quantity' => $add_qty), array('order_id' => $order_id, 'pid' => $p_pid));
        }
        $this->db->select('delivery_rate');
        $this->db->from('order');
        $this->db->where(array('id' => $order_id, 'status' => '1'));
        $order = $this->db->get()->row_array();
        $delivery_rate = $order['delivery_rate'];

        $this->db->select('quantity,price');
        $this->db->from('order_product');
        $this->db->where(array('order_id' => $order_id, 'status' => 1));
        $order_detail = $this->db->get()->result_array();
        //echo PRE; print_r($order_detail);die;
        $total = 0;
        foreach ($order_detail as $detail) {
            $total = ($detail['quantity'] * $detail['price']) + $total;
        }
        $order_total = $total + $delivery_rate;
        $query = $this->db->update('order', array('order_total' => $order_total), array('id' => $order_id, 'status' => '1'));
        if ($query) {
            return true;
        } else {
            return false;
        }
    }
    public function get_product_variant_image($pid, $ptable)
    {
        $returndata = array();
        if ($ptable == 'product') {
            $productdata = $this->get_productdata(array('id' => $pid, 'status' => '1'), 'single');
            $returndata['image_path'] = $productdata['path'];
        } else {
            $productdata = $this->getall_addons_productdata(array('t1.id' => $pid, 't1.status' => '1'), 'single');
            $returndata['image_path'] = $productdata['path'];
        }

        return $returndata;
    }

    public function check_published($subcatid)
    {
        $query =  $this->db->get_where('webcatgrid', array('subcat_id' => $subcatid, 'publish_status' => '1'));
        //echo $this->db->last_query();
        $rows = $query->num_rows();
        if ($rows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function update_publish_categorygrid($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $truequery = $this->db->get_where('webcatgrid', array('subcat_id' => $pid, 'status' => '1'));
            if ($truequery->num_rows() > 0) {
                $status = $this->db->update('webcatgrid', array('publish_status' => '1'), array('subcat_id' => $pid, 'status' => '1'));
            } else {
                $status = $this->db->insert('webcatgrid', array('publish_status' => '1', 'subcat_id' => $pid, 'status' => '1'));
            }
        } else {
            // want to unpublish
            $truequery = $this->db->get_where('webcatgrid', array('subcat_id' => $pid, 'status' => '1'));
            if ($truequery->num_rows() > 0) {
                $status = $this->db->update('webcatgrid', array('publish_status' => '0'), array('subcat_id' => $pid, 'status' => '1'));
            } else {
                $status = $this->db->insert('webcatgrid', array('publish_status' => '0', 'subcat_id' => $pid, 'status' => '1'));
            }
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function check_published_subcatproduct($subcatid)
    {
        $query =  $this->db->get_where('websubcatproduct', array('subcat_id' => $subcatid, 'publish_status' => '1'));
        //echo $this->db->last_query();
        $rows = $query->num_rows();
        if ($rows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function update_publish_subcatproduct($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $truequery = $this->db->get_where('websubcatproduct', array('subcat_id' => $pid, 'status' => '1'));
            if ($truequery->num_rows() > 0) {
                $status = $this->db->update('websubcatproduct', array('publish_status' => '1'), array('subcat_id' => $pid, 'status' => '1'));
            } else {
                $status = $this->db->insert('websubcatproduct', array('publish_status' => '1', 'subcat_id' => $pid, 'status' => '1'));
            }
        } else {
            // want to unpublish
            $truequery = $this->db->get_where('websubcatproduct', array('subcat_id' => $pid, 'status' => '1'));
            if ($truequery->num_rows() > 0) {
                $status = $this->db->update('websubcatproduct', array('publish_status' => '0'), array('subcat_id' => $pid, 'status' => '1'));
            } else {
                $status = $this->db->insert('websubcatproduct', array('publish_status' => '0', 'subcat_id' => $pid, 'status' => '1'));
            }
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function delete_status($postdata)
    {

        $table_name = $postdata['table'];
        $id = $postdata['id'];

        $update_status = $this->db->update("$table_name", array('status' => 0), array('id' => $id));
        echo $this->db->last_query();
        die;

        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }
    public function aprroved_review($postdata)
    {

        $table_name = $postdata['table'];
        $id = $postdata['id'];

        $update_status = $this->db->update("$table_name", array('status' => 2), array('id' => $id));
        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }
    public function unblock_delete_status($postdata)
    {
        $table_name = $postdata['table'];
        $id = $postdata['id'];
        $update_status = $this->db->update("$table_name", array('status' => '1'), array('id' => $id));
        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }
    public function delete_uesrstatus($postdata)
    {
        $table_name = $postdata['table'];
        $id = $postdata['id'];
        $update_status = $this->db->update("$table_name", array('status' => '0'), array('id' => $id));
        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }

    public function delete_variant($postdata)
    {
        $table_name = $postdata['table'];
        $variant_id = $postdata['vid'];
        $prod_id = $postdata['pid'];
        $location_id = $postdata['lid'];
        $update_status = $this->db->update("$table_name", array('status' => '0'), array('pid' => $prod_id, 'variant_id' => $variant_id, 'location_id' => $location_id));
        if ($update_status) {
            // remove from the admin stock
            $this->db->update('admin_stock', array('status' => '0'), array('pid' => $prod_id, 'variant_id' => $variant_id, 'location_id' => $location_id));
            return true;
        } else {
            return false;
        }
    }

    public function check_catdesign($catid)
    {
        $query =  $this->db->get_where('webcatdesign', array('cat_id' => $catid));
        $rows = $query->num_rows();
        $data = $query->row_array();
        if ($rows > 0) {
            return $data;
        } else {
            return false;
        }
    }

    public function update_publish_catdesign($pid, $status)
    {
        if ($status == 'true') {
            // want to publish
            $truequery = $this->db->get_where('webcatdesign', array('cat_id' => $pid, 'status' => '1'));
            if ($truequery->num_rows() > 0) {
                $status = $this->db->update('webcatdesign', array('publish_status' => '1'), array('cat_id' => $pid, 'status' => '1'));
            } else {
                $status = $this->db->insert('webcatdesign', array('publish_status' => '1', 'cat_id' => $pid, 'status' => '1'));
            }
        } else {
            // want to unpublish
            $truequery = $this->db->get_where('webcatdesign', array('cat_id' => $pid, 'status' => '1'));
            if ($truequery->num_rows() > 0) {
                $status = $this->db->update('webcatdesign', array('publish_status' => '0'), array('cat_id' => $pid, 'status' => '1'));
            } else {
                $status = $this->db->insert('webcatdesign', array('publish_status' => '0', 'cat_id' => $pid, 'status' => '1'));
            }
        }
        if ($status == true) {
            return true;
        } else {
            return false;
        }
    }

    public function update_catdesign_type($pid, $design_type, $subcat, $publish_status)
    {
        if ($design_type != '-') {
            $truequery = $this->db->get_where('webcatdesign', array('cat_id' => $pid, 'status' => '1'));
            //echo $this->db->last_query();
            if ($truequery->num_rows() > 0) {
                // update val
                if (!empty($subcat)) {
                    $subcat = json_encode($subcat);
                    $status = $this->db->update('webcatdesign', array('design_type' => "$design_type", 'publish_status' => "$publish_status", 'subcat_id' => $subcat), array('cat_id' => $pid, 'status' => '1'));
                } else {
                    $status = $this->db->update('webcatdesign', array('design_type' => "$design_type", 'publish_status' => "$publish_status", 'subcat_id' => ''), array('cat_id' => $pid, 'status' => '1'));
                }
            } else {
                // insert val
                if (!empty($subcat)) {
                    $subcat = json_encode($subcat);
                    $status = $this->db->insert('webcatdesign', array('design_type' => "$design_type", 'cat_id' => $pid, 'publish_status' => "$publish_status", 'subcat_id' => $subcat, 'status' => '1'));
                } else {
                    $status = $this->db->insert('webcatdesign', array('design_type' => "$design_type", 'cat_id' => $pid, 'publish_status' => "$publish_status", 'status' => '1'));
                }
            }
            //echo $this->db->last_query();
            if ($status == true) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function getall_category_from_webdesign()
    {
        $this->db->select('t1.*,t2.name as catname,t2.slug as catslug');
        $this->db->from('webcatdesign as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        $this->db->where(array('t1.publish_status' => '1', 't1.status' => '1'));
        $query = $this->db->get();
        //echo $this->db->last_query();
        $return = $query->result_array();
        return $return;
    }
    public function getall_category_from_webdesignup()
    {
        $this->db->select('t1.*,t2.name as catname,t2.slug as catslug');
        $this->db->from('webcatdesign as t1');
        $this->db->join('subcategory as t2', 't1.cat_id = t2.id');
        $this->db->where(array('t1.publish_status' => '1', 't1.status' => '1'));
        $query = $this->db->get();
        //echo $this->db->last_query();
        $return = $query->result_array();
        return $return;
    }

    public function save_profilepic($data)
    {
        $cust_id = $data['cust_id'];
        unset($data['cust_id']);
        $update_status = $this->db->update('customer_detail', $data, array('id' => $cust_id));
        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }

    public function get_webmenu($where)
    {
        $query = $this->db->get_where('webmenu', $where);
        $allwebmenu = $query->result_array();
        return $allwebmenu;
    }



    public function save_shopdetail($postdata)
    {
        // echo PRE;
        // print_r($_FILES);
        // print_r($postdata);die;
        $return = array();
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $query = $this->db->get_where('shopdetail', array('username' => $postdata['username'], 'password' => $postdata['password'], 'status' => '1'));
        if ($query->num_rows() == 0) {
            unset($postdata['addshop']);
            $insertstatus = $this->db->insert('shopdetail', $postdata);
            // echo $this->db->last_query();die;
            if ($insertstatus) {


                $insertid = $this->db->insert_id();
                $password = $postdata['password'];
                $role = 2;
                $salt = random_string('alnum', 16);
                $date = date('Y-m-d H:i:s');
                $enc_password = md5($password . SITE_SALT . $salt);
                $userInsertData = array(
                    'username' => $postdata['username'], 'mobile' => $postdata['mobile'], 'name' => $postdata['name'], 'email' => $postdata['email'],
                    'password' => $enc_password, 'vp' => $password, 'role' => $role, 'salt' => $salt, 'refer_table' => 'shopdetail', 'row_id' => $insertid, 'created_on' => $date, 'status' => '1'
                );
                $finalstatus = $this->db->insert('users', $userInsertData);
                $message = 'New Shop Added' . $postdata['username'];
                $queryies = $this->db->insert('notice', array('role' => 'shop', 'message' => $message));
                // echo $this->db->last_query();die;
                if ($finalstatus) {
                    $return['status'] = true;
                    $return['msg'] = 'Shop Added Successfully !!';
                } else {
                    $return['status'] = false;
                    $return['msg'] = 'Not Added as Dashboard User !!';
                }
            } else {
                $return['status'] = false;
                $return['msg'] = 'Shop Detail Not Saved !!';
            }
        } else {
            $return['status'] = false;
            $return['msg'] = 'Already a username and password combination added !!';
        }
        return $return;
    }

    public function getall_tags($where = array(), $type = 'all')
    {
        $this->db->select('*');
        $this->db->from('tags');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function save_tags()
    {
        $postdata = $this->input->post();
        $insertstatus = $this->db->insert('tags', $postdata);
        // print_r($this->db->last_query());die;
        if ($insertstatus) {
            return true;
        } else {
            return false;
        }
    }

    public function update_tags($postdata, $editid)
    {
        $insertstatus = $this->db->update('tags', array('name' => $postdata), array('id' => $editid));
        // print_r($this->db->last_query());die;
        if ($insertstatus) {
            return true;
        } else {
            return false;
        }
    }

    public function delete_tags($id)
    {
        $shopstatus = $this->db->update('tags', array('status' => '0'), array('id' => $id));
        // print_r($this->db->last_query());die;
        if ($shopstatus) {
            return true;
        } else {
            return false;
        }
    }


    public function delete_shop($id)
    {
        $shopstatus = $this->db->update('shopdetail', array('status' => '0'), array('id' => $id));
        if ($shopstatus) {
            $userstatus = $this->db->update('users', array('status' => '0'), array('refer_table' => 'shopdetail', 'row_id' => $id));
            if ($userstatus) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function delete_offer($id)
    {
        $shopstatus = $this->db->delete('offerarea', array('id' => $id));
        if ($shopstatus) {
            return true;
        } else {
            return false;
        }
    }
    public function delete_staff($id)
    {
        $shopstatus = $this->db->update('staff', array('status' => '0'), array('id' => $id));
        if ($shopstatus) {
            $userstatus = $this->db->update('users', array('status' => '0'), array('refer_table' => 'shopdetail', 'row_id' => $id));
            if ($userstatus) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function update_shopdetail($postdata, $editid)
    {

        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $query = $this->db->get_where('shopdetail', array('username' => $postdata['username'], 'password' => $postdata['password'], 'status' => '1', 'id !=' => $editid));
        if ($query->num_rows() == 0) {
            $insertstatus = $this->db->update('shopdetail', $postdata, array('id' => $editid));
            if ($insertstatus) {
                $insertid = $editid;
                $password = $postdata['password'];
                $salt = random_string('alnum', 16);
                $date = date('Y-m-d H:i:s');
                $enc_password = md5($password . SITE_SALT . $salt);
                $userInsertData = array(
                    'username' => $postdata['username'], 'mobile' => $postdata['mobile'], 'name' => $postdata['name'], 'email' => $postdata['email'],
                    'password' => $enc_password, 'vp' => $password, 'salt' => $salt, 'refer_table' => 'shopdetail', 'created_on' => $date
                );
                $finalstatus = $this->db->update('users', $userInsertData, array('row_id' => $editid));

                if ($finalstatus) {
                    $return['status'] = true;
                    $return['msg'] = 'Shop Updated Successfully !!';
                } else {
                    $return['status'] = false;
                    $return['msg'] = 'Not Updated as Dashboard User !!';
                }
            } else {
                $return['status'] = false;
                $return['msg'] = 'Shop Detail Not Saved !!';
            }
        } else {
            $return['status'] = false;
            $return['msg'] = 'Already a username and password combination added !!';
        }
        return $return;
    }
    public function update_offerdetail($postdata, $id)
    {
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $insertstatus = $this->db->update('offerarea', $postdata, array('id' => $id));
        // echo $this->db->last_query();die;
        if ($insertstatus) {
            $return['status'] = true;
            $return['msg'] = 'Shop Updated Successfully !!';
        } else {
            $return['status'] = false;
            $return['msg'] = 'Not Updated as Dashboard User !!';
        }

        return $return;
    }

    public function getall_userdata($where = array(), $type = 'all')
    {
        $this->db->select('*');
        $this->db->from('users');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function getshopdetail($where = array())
    {
        $userdata = $this->db->get_where('users', $where)->row_array();

        if (!empty($userdata)) {
            $rowid = $userdata['row_id'];
            $role = $userdata['role'];
            if ($role == 1) {
                $query = $this->db->get_where('shopdetail', array('id' => $rowid, 'status' => '1'));
                $detail = $query->row_array();
                return $detail;
            } elseif ($role == 2) {
                $query = $this->db->get_where('shopdetail', array('id' => $rowid, 'status' => '1'));
                $detail = $query->row_array();
                return $detail;
            } elseif ($role == 3) {
                $query = $this->db->get_where('staff', array('id' => $rowid, 'status' => '1', 'block' => 1));

                $detail = $query->row_array();
                return $detail;
            }
        } else {
            $detail = array();

            return $detail;
        }
    }
    public function getall_shopdata($where = array(), $type = 'all')
    {
        // $this->db->select('t1.*,t2.name as statename,t3.name as districtname,t4.name as location_name,t5.name as bankname');
        $this->db->select('t1.*,t2.name as statename,t3.name as districtname,t1.postoffice_id as location_name,t5.name as bankname');
        $this->db->from('shopdetail as t1');
        $this->db->join('area as t2', "t1.state_id = t2.id");
        $this->db->join('area as t3', "t1.district_id = t3.id");
        // $this->db->join('area as t4', "t1.postoffice_id = t4.id");
        $this->db->join('banks as t5', "t1.bank_id = t5.id");
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_offerdata($where = array(), $type = 'all')
    {
        $this->db->where($where);
        $query = $this->db->get('sm_offerarea');
        // echo $this->db->last_query();die;

        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_shopdetail($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('shopdetail', $where);
        //echo $this->db->last_query();
        if ($query) {
            if ($type == 'all') {
                $shoplist = $query->result_array();
            } else {
                $shoplist = $query->row_array();
            }
            return $shoplist;
        } else {
            return $this->db->error();
        }
    }
    public function save_variantqty($postdata)
    {
        //echo PRE;print_r($postdata);die;
        if ($postdata['discount'] != 0) {
            $vprice = $postdata['variant_price'];
            $disc_percent = $postdata['discount'] / 100;
            $disc_price = round($vprice - ($vprice * $disc_percent));
        } else {
            $disc_price = $postdata['variant_price'];
        }
        $return = array();
        $retun['status'] = false;
        $retun['msg'] = 'Please Try Again !!';
        $postdata['variant_offerprice'] = $disc_price;
        $postdata['status'] = '1';
        $check_variant = $this->db->get_where('product_variant', array('pid' => $postdata['pid'], 'variant_id' => $postdata['variant_id'], 'location_id' => $postdata['location_id'], 'status' => '1'));
        if ($check_variant->num_rows() > 0) {
            $return['status'] = false;
            $return['msg'] = 'Already a variant Present !!';
        } else {
            $insert_status = $this->db->insert('product_variant', $postdata);
            if ($insert_status) {
                // add to admin stock     
                $prodquery = $this->db->get_where('product', array('id' => $postdata['pid']));
                $productdata = $prodquery->row_array();
                $stockarray = array(
                    'pid' => $postdata['pid'], 'pcode' => $productdata['pcode'], 'variant_id' => $postdata['variant_id'], 'location_id' => $postdata['location_id'], 'quant' => $postdata['variant_stock_qty'],
                    'rate' => $postdata['variant_offerprice'], 'record_id' => $postdata['pid'], 'table_name' => 'product', 'stock_type' => 'PREV', 'made_on' => date('Y-m-d H:i:s')
                );
                //print_r($stockarray);
                $insert_status = $this->db->insert('admin_stock', $stockarray);
                if ($insert_status) {
                    $return['status'] = true;
                    $return['msg'] = 'Variant Added Successfully !!';
                } else {
                    $return['status'] = false;
                    $return['msg'] = 'Not Added To Admin Stock !!';
                }
            } else {
                $return['status'] = false;
                $return['msg'] = 'Not Added To Product Variant !!';
            }
        }
        return $return;
    }
    public function getall_state($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('area', $where);
        //echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_district($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('area', $where);
        //echo $this->db->last_query();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }

        return $return;
    }
    public function getall_city($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('area', $where);
        //echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }

        return $return;
    }

    public function get_deliverydetail($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as district,t3.product_name as product');
        $this->db->from('deliverydetail as t1');
        $this->db->join('area as t2', 't1.district_id = t2.id');
        $this->db->join('product as t3', 't1.prod_id = t3.id');
        $this->db->where($where);
        $query = $this->db->get();
        //  echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_attribute($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as cat_name');
        $this->db->from('attribute as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id'); //category to subcategory
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();

        if ($type == 'all') {
            $allattribute = $query->result_array();
            if (!empty($allattribute)) {
                foreach ($allattribute as $key => $attr) {
                    $attrvaluedata = $this->db->get_where('attributevalue', array('status' => '1', 'attr_id' => $attr['id']))->result_array();
                    if (!empty($attrvaluedata)) {
                        $attrvalue = array_column($attrvaluedata, 'name');
                        $attrvalue_id = array_column($attrvaluedata, 'id');
                        $allattribute[$key]['value'] = json_encode($attrvalue);
                        $allattribute[$key]['attrvalue_id'] = json_encode($attrvalue_id);
                    }
                }
            }
            return $allattribute;
        } else {
            $attribute = $query->unbuffered_row('array');
            if (!empty($attribute)) {
                $attrvaluedata = $this->db->get_where('attributevalue', array('status' => '1', 'attr_id' => $attribute['id']))->result_array();
                if (!empty($attrvaluedata)) {
                    $attrvalue = array_column($attrvaluedata, 'name');
                    $attrvalue_id = array_column($attrvaluedata, 'id');
                    $attribute['value'] = json_encode($attrvalue);
                    $attribute['attrvalue_id'] = json_encode($attrvalue_id);
                }
            }
            return $attribute;
        }
    }

    public function getall_attributeup($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as cat_name');
        $this->db->from('attribute as t1');
        $this->db->join('category as t2', 't1.cat_id = t2.id');
        // $this->db->join('subcategory as t2','t1.cat_id = t2.id');
        $this->db->where($where);
        $this->db->order_by('t1.id', 'desc');
        $query = $this->db->get();
        // echo $this->db->last_query();die;

        if ($type == 'all') {
            $allattribute = $query->result_array();
            if (!empty($allattribute)) {
                foreach ($allattribute as $key => $attr) {
                    $attrvaluedata = $this->db->get_where('attributevalue', array('status' => '1', 'attr_id' => $attr['id']))->result_array();
                    if (!empty($attrvaluedata)) {
                        $attrvalue = array_column($attrvaluedata, 'name');
                        $attrvalue_id = array_column($attrvaluedata, 'id');
                        $allattribute[$key]['value'] = json_encode($attrvalue);
                        $allattribute[$key]['attrvalue_id'] = json_encode($attrvalue_id);
                    }
                }
            }
            return $allattribute;
        } else {
            $attribute = $query->unbuffered_row('array');
            if (!empty($attribute)) {
                $attrvaluedata = $this->db->get_where('attributevalue', array('status' => '1', 'attr_id' => $attribute['id']))->result_array();
                if (!empty($attrvaluedata)) {
                    $attrvalue = array_column($attrvaluedata, 'name');
                    $attrvalue_id = array_column($attrvaluedata, 'id');
                    $attribute['value'] = json_encode($attrvalue);
                    $attribute['attrvalue_id'] = json_encode($attrvalue_id);
                }
            }
            return $attribute;
        }
    }

    public function save_attribute($data)
    {
        //echo PRE;print_r($data);die;
        if (empty($data['values'])) {
            // simple insert
            $check_array = array('cat_id' => $data['cat_id'], 'name' => $data['name'], 'status' => '1');
            $presense = $this->db->get_where('attribute', $check_array)->num_rows();
            if ($presense > 0) {
                return false;
            }
            unset($data['values']);
            $data['added_on'] = date('Y-m-d H:i:s');
            $status = $this->db->insert('attribute', $data);
            if ($status == true) {
                return true;
            } else {
                return false;
            }
        } else {
            // check values for empty value
            $values = $data['values'];
            $sanitized_value = array();
            foreach ($values as $val) {
                if (!empty($val)) {
                    $sanitized_value[] = $val;
                }
            }

            $check_array = array('cat_id' => $data['cat_id'], 'name' => $data['name'], 'status' => '1');
            $presense = $this->db->get_where('attribute', $check_array)->num_rows();
            if ($presense > 0) {
                return false;
            }
            unset($data['values']);
            $data['added_on'] = date('Y-m-d H:i:s');
            $data['value'] = json_encode($sanitized_value);
            $status = $this->db->insert('attribute', $data);
            if ($status == true) {
                $insert_id = $this->db->insert_id();
                if (!empty($sanitized_value)) {
                    foreach ($sanitized_value as $sanvalue) {
                        $this->db->insert('attributevalue', array('attr_id' => $insert_id, 'name' => $sanvalue, 'added_on' => date('Y-m-d H:i:s'), 'status' => '1'));
                    }
                }
                return true;
            } else {
                return false;
            }
        }
    }

    public function update_attribute($data)
    {
        $data['added_on'] = date('Y-m-d H:i:s');
        $editid = $data['edit_id'];
        $attrvalueid = $data['attrvalue_id'];
        unset($data['edit_id'], $data['attrvalue_id']);

        if (empty($data['values'][0])) {
            // simple insert
            $check_array = array('cat_id' => $data['cat_id'], 'name' => $data['name'], 'status' => '1', 'id !=' => $editid);
            $presense = $this->db->get_where('attribute', $check_array)->num_rows();
            if ($presense > 0) {
                return false;
            }
            unset($data['values']);
            $data['value'] = '';
            $status = $this->db->update('attribute', $data, array('id' => $editid));
            if ($status == true) {
                $this->db->update('attributevalue', array('status' => '0'), array('attr_id' => $editid, 'status' => '1'));
                return true;
            } else {
                return false;
            }
        } else {

            $values = $data['values'];
            $sanitized_value = array();
            $insert_value = array();
            $update_value = array();
            foreach ($values as $key => $val) {
                if (!empty($val)) {
                    $sanitized_value[] = $val;
                    if ($attrvalueid[$key] == '-1') {
                        // insert these one
                        $insert_value[] = $val;
                    } else {
                        // update these
                        $update_value[] = $val;
                    }
                }
            }

            $check_array = array('cat_id' => $data['cat_id'], 'name' => $data['name'], 'status' => '1', 'id !=' => $editid);
            $presense = $this->db->get_where('attribute', $check_array)->num_rows();
            if ($presense > 0) {
                return false;
            }
            unset($data['values']);
            $data['value'] = json_encode($sanitized_value);
            $status = $this->db->update('attribute', $data, array('id' => $editid));
            //var_dump($status);
            //echo $this->db->last_query();die;
            if ($status == true) {
                $this->db->update('attributevalue', array('status' => '0'), array('attr_id' => $editid, 'status' => '1'));
                if (!empty($update_value)) {
                    foreach ($update_value as $uvalue) {
                        $this->db->update('attributevalue', array('status' => '1'), array('attr_id' => $editid, 'name' => $uvalue, 'status' => '0'));
                    }
                }
                if (!empty($insert_value)) {
                    foreach ($insert_value as $ivalue) {
                        $this->db->insert('attributevalue', array('status' => '1', 'attr_id' => $editid, 'name' => $ivalue, 'added_on' => date('Y-m-d H:i:s')));
                    }
                }
                return true;
            } else {
                return false;
            }
        }
    }

    public function getall_attributevalue($where = array(), $type = 'all')
    {
        $query = $this->db->get_where('attributevalue', $where);
        // echo $this->db->last_query();die;
        if ($type == 'all') {
            // print_r($result);die;
            $result = $query->result_array();
        } else {
            $result = $query->row_array();
            // print_r($result);die;
        }

        return $result;
    }
    public function generate_combinations1($array)
    {

        $results = array();
        foreach ($array as $k => $element) {
            foreach ($element as $v) {
                if (!empty($array[$k + 1])) {
                    foreach ($array[$k + 1] as $t) {
                        if (empty($results)) {
                            $results[] = array($v, $t);
                        } else {
                            $history = array();
                            foreach ($results as $res) {
                                if ($v == end($res)) {
                                    $history[] = $res;
                                }
                            }
                            if (!empty($history)) {
                                foreach ($history as $hist) {
                                    $results[] = array_merge($hist, array($t));
                                }
                            } else {
                                $results[] = array($v, $t);
                            }
                        }
                    }
                }
            }
        }
        foreach ($results as $key => $result) {
            if (count($array) != count($result)) {
                unset($results[$key]);
            }
        }
        return $results;
    }
    public function getall_banks($where, $type = 'all')
    {
        $query = $this->db->get_where('banks', $where);
        if ($query) {
            if ($type == 'all') {
                return $query->result_array();
            } else {
                return $query->row_array();
            }
        } else {
            return $this->db->error();
        }
    }
    public function save_barcode($data)
    {
        $sql = $this->db->insert('barcode', $data);
        if ($sql) {
            return true;
        } else {
            return $this->db->error();
        }
    }
    public function getall_barcodelist($where, $type = 'all')
    {
        $this->db->select('t1.*,t2.product_name');
        $this->db->from('barcode as t1');
        $this->db->join('product as t2', 't1.prod_id=t2.id');
        $this->db->where($where);
        $sql = $this->db->get();
        //echo $this->db->last_query();die;
        if ($sql) {
            if ($type == 'all') {
                return $sql->result_array();
            } else {
                return $sql->row_array();
            }
        }
    }
    public function get_barcodedata($where, $type = 'all')
    {
        $this->db->select('t1.barcode,t1.image,t2.product_name,t2.pcode,t3.*');
        $this->db->from('barcode as t1');
        $this->db->join('product as t2', 't1.prod_id=t2.id');
        $this->db->join('stock_detail as t3', 't1.prod_id=t3.pid AND t1.attr_value=t3.attr_value');
        $this->db->order_by("t3.made_on", "ASC");
        $this->db->where($where);
        $sql = $this->db->get();
        if ($sql) {
            if ($type == 'all') {
                return $sql->result_array();
            } else {
                return $sql->row_array();
            }
        } else {
            return false;
        }
    }
}
