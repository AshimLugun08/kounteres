<?php
class Sales extends CI_controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Sales_model');
		// checklogin();
	}

	public function get_order_details()
	{
		$data['title'] = "Orders";
		$data['datatable'] = true;
		$data['datatableexport'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['orderdetails'] = $this->Inv_model->selectbyquery('order',array('status'=>'1','shop_id'=>$shop_id));
		//echo PRE;print_r($data);die;
		$this->template->load('adminpanel/sales/order', 'detail', $data);
	}
	public function filter_order_list(){
		
	
        $from=$this->input->post('from');
        $to=$this->input->post('to');
		$shopID=$this->input->post('shopID');
        $where=array();
        if($from != '' && $to != '' && !empty($shopID)){
            $where['t1.added_on>=']=$from;
            $where['t1.added_on<=']=$to;
            $where['t1.status']=1;
			$where['t1.shop_id']=$shopID;
        }else{
			$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
			$where['t1.added_on>=']=$from;
            $where['t1.added_on<=']=$to;
            $where['t1.status']=1;
			$where['t1.shop_id']=$shop_id;

		}

        $data['orderlist']=$this->Master_model->getall_orderdata($where,'all');

        $this->load->view('adminpanel/sales/order/vieallnew.php',$data);
    }

    public function filter_orderstatus_list(){
    	 $from=$this->input->post('from');
        $to=$this->input->post('to');
        $where=array();
        if($from != '' && $to != ''){
            $where['t1.added_on>=']=$from;
            $where['t1.added_on<=']=$to;
            $where['t1.status']=1;
        }
        $data['orderlist']=$this->Master_model->getall_orderdata($where,'all');

        $this->load->view('adminpanel/sales/order/orderplacedatewise.php',$data);


    }
	public function orders() 	
	{
		$data['title'] = 'Order Detail';
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		// $data['allshops'] = $this->Master_model->getlist();
		$data['allshops'] = $this->Shop_model->getall_shopdataactive(array('t1.status'=>'1','t1.block'=>0),'all'); 
		$shop_id = $shopdetails['id'];

		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		if($this->session->role=='1'){
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1'), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['check']=1;

			$data['stafflist'] = $this->db->get_where('staff',array('status'=>'1'))->result_array();
			$this->template->load('adminpanel/sales/order','viewall', $data);
		}else{
			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.shop_id'=>$shop_id), 'all');
			$data['orderlist'] = $orderdatalist;
			$data['check']=0;

			$data['stafflist'] = $this->db->get_where('staff',array('status'=>'1'))->result_array();
			$this->template->load('adminpanel/sales/order','viewall', $data);
		}

		
	}
	public function orderproducts($id=NULL){
		if($id == NULL){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $data['title'] = 'Order Products';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/'=>'Dashboard');
	    $data['orderlist'] = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.id'=>$id), 'single');
		$data['orderdetails'] = $this->Master_model->getall_orderdata_detail(array('t1.status'=>'1','t1.order_id'=>$id),'all');
		$data['current_delivery'] = $this->Master_model->current_delivery(array('t1.order_id'=>$id));
		$data['stafflist'] = $this->db->get_where('staff',array('status'=>'1','block'=>'1'))->result_array();
		$data['order_id']=$id;
		$data['allstatus'] = $this->db->get_where('sm_status',array('status'=>'1'))->result_array();
		

		$tokenr =$this->Account_model->getshiprockettoken();
		// echo PRE;
		// print_r($data);die;
		$curl = curl_init();

		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/settings/company/pickup',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'Authorization: Bearer '.$tokenr,
		),
		));

		$response = curl_exec($curl);
		$adata=json_decode($response,true);
		// echo PRE;
		// print_r($adata);die;
		$data['pickup']=$adata['data']['shipping_address']; /// receving address for shiprocket delivery persons


		curl_close($curl);
        $this->template->load('adminpanel/sales/order','productdetail',$data);
		
	}
	public function orderdispatch($id=NULL){
		if($id == NULL){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $orderstatus = $this->db->update('order',array('delivery_status'=>2),array('id'=>$id));
        if($orderstatus == true){

        	redirect($_SERVER['HTTP_REFERER']);

        }

	}

	public function calculate_taxoforder($id=null){
	
		$orderlist = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.id'=>$id), 'single');
		$orderdetails = $this->Master_model->getall_orderdata_detail(array('t1.status'=>'1','t1.order_id'=>$id),'all');
        if(!empty($orderdetails)){ $i=0;$gst_tot=0;
			foreach($orderdetails as $o_details){ $i++;
				  $prdon_qty=$o_details['price'] * $o_details['quantity'];
                            //    if($o_details['discount'] != 0){
                            //           $discount=$o_details['discount']/100;
                            //    }else{
                            //           $discount= 0;
                            //    }
                                      $gst_amt= round($prdon_qty - ($prdon_qty * (100 / (100 + ($o_details['gst_rate']*100)))),2);
									  $gst_tot= $gst_tot + $gst_amt;
			}
			$this->db->update('order',array('tax'=>$gst_tot),array('id'=>$id));
		}
	}
	public function upd_ordstatus(){
		$data=$this->input->post();
		// echo $data;
		$check=$this->db->get_where('order_status',array('status'=>$data['status'],'order_id'=>$data['order_id']))->num_rows();
		if($check==0){
			$data['added_on']=date('Y-m-d h:i:s');
			$ins_status=$this->db->insert('order_status',$data);
			$upd_sts=$this->db->update('order',array('delivery_status'=>$data['status']),array('id'=>$data['order_id']));
			
			if($ins_status && $upd_sts){
				echo "1";
			}else{
				echo "0";
			}
		}else{
			echo "0";
		}

	}
	public function outdelivery($id=NULL){
		if($id == NULL){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $orderstatus = $this->db->update('order',array('delivery_status'=>3),array('id'=>$id));
        if($orderstatus == true){

        	redirect($_SERVER['HTTP_REFERER']);

        }

	}
	public function orderdelivered($id=NULL){
		if($id == NULL){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $orderstatus = $this->db->update('order',array('delivery_status'=>4,'delivery_date'=>date('Y-m-d')),array('id'=>$id));
        if($orderstatus == true){

        	redirect($_SERVER['HTTP_REFERER']);

        }

	}

	public function orderdetail1()
	{
		$id = $this->uri->segment(4);
	
		$data['title'] = 'Order Detail';
		$data['datatable'] = true;
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		$list = $this->Master_model->getall_orderdata_detail(array('t1.status' => '1','t1.order_id' => $id), 'all');		
		$data['list'] = $list;		
		foreach ($list as $val) {
			$shipping = array('address' => $val['delivery_address'], 'district' => $val['delivery_zone'], 'state' => $val['delivery_state'], 'pincode' => $val['delivery_pincode'], 'custname' => $val['custname'], 'delivery_date' => $val['delivery_date']);
		}
		if(!empty($list[0]['cust_id'])){
			$data['shipping'] = $shipping;			
			$cust_id = $list[0]['cust_id'];
			$data['cust'] = $this->Inv_model->selectbyquery1("customer_detail", "`id`='$cust_id'");
			$data['billing'] = $this->Inv_model->selectbyquery1("customer_address", "`cust_id`='$cust_id'");
			$data['order_id'] = $id;
			//echo PRE;print_r($data);die;
			$data['title'] = 'Waybill';
			$this->load->view('includes/top-section', $data);
			$this->load->view('includes/header', $data);
			$this->load->view('adminpanel/sales/waybill', $data);
		}else{
			redirect('admin/sales/orderdetail');
		}
	}
	public function waybill()
	{
		$id = $this->uri->segment(4);
		$data['datatable'] = true;
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		$data['order'] = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.id'=>$id), 'single');
		$data['order_product'] = $this->Master_model->getall_orderdata_detail(array('t1.status'=>'1','t1.order_id'=>$id),'all');
		$data['coupondata'] = $this->db->get_where('gift',array('order_id'=>$id,'status'=>0))->row_array();
		$data['deliveryfreeon'] = $this->db->get_where('deliveryamt',array('id'=>1))->row_array();
	
		$data['order_id'] = $id;
		// echo PRE;
		// print_r($data);die;
		$data['title'] = 'Waybill';
			$this->load->view('includes/top-section', $data);
			// $this->load->view('includes/header', $data);
		$this->load->view('adminpanel/sales/waybill',$data);
	}
	
	public function send_waysms($orderid){
		$orderdetail = $this->Inv_model->selectbyquery1("order", array('id'=>$orderid));
		$customerdata = $this->Inv_model->selectbyquery1("customer_detail", array('id'=>$orderdetail['cust_id']));
		// send sms
		if(!empty($orderdetail['order_no'])){
			$urlpart = md5($orderdetail['order_no']);
			$fullurl = base_url("/bill/$urlpart");
			$message = "Hii $customerdata[name],\n Please Download your Bill for Order No $orderid.From Below link\n$fullurl";
			$mobile = $customerdata['mobile_no'];
			$this->load->helper('sms');
			$sent_status = send_sms(array('mobile'=>$mobile,'message'=>$message));
			if($sent_status){
				$this->session->set_flashdata('msg', "Sms Sent Successfully !!");
			}else{
				$this->session->set_flashdata('err_msg', "Something Went wrong while sending sms !!");
			}
			redirect('admin/sales/get_order_details');
		}else{
			redirect('admin/sales/get_order_details');
		}		
	}
	public function updatepaystatus(){
		$order_id=$this->uri->segment('4');
		$sql=$this->db->update('order',array('payment_status'=>'1'),array('id'=>$order_id));
		if($sql){
			$this->session->set_flashdata('msg', "Payment Done ");
		} else {
			$this->session->set_flashdata('err_msg', "Payment Not Done");
		}
		redirect($_SERVER['HTTP_REFERER']);	
	}
	// public function upd_ordstatus(){
	// 	$data=$this->input->post();
	
	// 		$data['added_on']=date('Y-m-d h:i:s');
	// 		$ins_delivery=$this->db->insert('delivery',$data);
			
			
	// 		if($ins_delivery){
	// 			echo "1";
	// 		}else{
	// 			echo "0";
	// 		}
		

	// }
	// public function makepayment(){
	// 		$data['title'] = 'Make Payment';
	// 		$data['datatable'] = true;
	// 		$data['breadcrumb'] = array('admin/' => 'Dashboard');
	// 		$role=$this->session->role;
	// 		$userid = $this->session->user;
	// 		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
	// 		$shop_id = $shopdetails['id'];
	// 		if($role=='1'){
	// 			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.shop_id >'=>$shop_id,'t1.payment_method'=>'1','t1.transfer_amt_id'=>'0'), 'all');
	// 		}else{
	// 			$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.shop_id'=>$shop_id,'t1.payment_method'=>'0','t1.transfer_amt_id'=>'0'), 'all');	
	// 		}
	// 		$data['orderlist'] = $orderdatalist;
	// 		$this->template->load('adminpanel/sales','makepayment', $data);
	// }
	
	public function payment($id=NULL){
		if($id == NULL){
            redirect($_SERVER['HTTP_REFERER']);
        }
		
        $data['title'] = 'Payment';
        $data['datatable'] = true;
        $data['breadcrumb'] = array('admin/'=>'Dashboard');
		$userid = $this->session->user;
		$data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$orderdatalist = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.id'=>$id), 'single');
		$data['orderlist'] = $orderdatalist;
        $orderdata_detail = $this->Master_model->getall_orderdata_detail(array('t1.status'=>'1','t1.order_id'=>$id),'all');
        $data['orderdetails'] = $orderdata_detail;
		$data['allstatus'] = $this->db->get_where('sm_status',array('status'=>'1'))->result_array();
       	//echo PRE;print_r($orderdata_detail);die;
        $this->template->load('adminpanel/sales','payment',$data);
	}
	public function transfer_payment(){
		$data=$this->input->post();
		$data['added_on']=date('Y-m-d H:m:s');
		//echo PRE;print_r($data);die;
		$sql=$this->db->insert('payment',$data);
		$id=$this->db->insert_id();
		
		$upd_sql=$this->db->update('order',array('transfer_amt_id'=>$id),array('id'=>$data['order_id']));
		if($sql && $upd_sql){
			$this->session->set_flashdata("msg","Shop Payment Successfull !!");
		}else{
			$this->db->delete('payment',array('id'=>$id));
			$this->session->set_flashdata("err_msg","Shop Payment Failed !!");
		}
		redirect('admin/sales/makepayment');
	}
	public function payment_report(){
		$data['title'] = 'Payment Report';
			$data['datatable'] = true;
			$data['breadcrumb'] = array('admin/' => 'Dashboard');
			$role=$this->session->role;
			$userid = $this->session->user;
			$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
			$shop_id = $shopdetails['id'];
			if($role=='1'){
			$data['reportlist']=$this->Sales_model->getall_paymentreport(array('t1.status'=>'1','from_shop'=>$shop_id),'all');
			}else{
			$data['reportlist']=$this->Sales_model->getall_paymentreport(array('t1.status'=>'1','to_shop'=>$shop_id),'all');
			}
			$this->template->load('adminpanel/sales','payment_report', $data);
		}
		public function pay_toshop(){
		$postdata=$this->input->post();
		unset($postdata['pay']);
	 	$date=date('Y-m-d H:i:s');
        $time1 = microtime(true);
        $this->load->library('dmt_request');
		$data=$this->Master_model->getall_shopdata(array('t1.id'=>$postdata['to_shop'],'t1.status'=>'1'),'single');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$role=  $this->session->role;
		$postdata['mobile']=$data['mobile'];
		$postdata['from_shop']=$data['parent_id'];
		$postdata['bankname']=$data['bankname'];
		$postdata['branch']=$data['branch'];
		$postdata['ifsc']=$data['ifsc'];
		$postdata['acc_no']=$data['acc_no'];
		$postdata['acc_name']=$data['acc_name'];
		$postdata['pay_via']='jolo';
		$postdata['transfer_amt']=floor($postdata['transfer_amt']);
		$insert_payment=$this->db->insert('payment',array('order_id'=>$postdata['order_id'],'from_shop'=>$postdata['from_shop'],'to_shop'=>$postdata['to_shop'],'pay_via'=>'pay_via','transfer_amt'=>$postdata['transfer_amt'],'shop_id'=>$shop_id,'role'=>$role));
	
		if($insert_payment){
		$pay_id=$this->db->insert_id();

        $text="";
                $text.=date('d-m-Y H:i:s')." : To : ".$postdata['to_shop']." : Order Id".$postdata['order_id']."\n";
                $result=$this->dmt_request->sendrequest($postdata);
			// print_r($result);die;
               	$response=json_encode($result);
                $data=array("payment_details"=>$response);
                if($result['status']=="ACCEPTED" || $result['status']=="SUCCESS"){
                    $data['status']=1;
                    $data['payment_date']=$date;
                    $res=$this->db->update("payment",$data,array("id"=>$pay_id));
					$this->db->update("order",array('transfer_amt_id'=>$pay_id),array("id"=>$postdata['order_id']));
                }
                
                if($result['status']=="FAILED"){
                    $data['payment_status']=2;
                    $data['payment_date']=$date;
                    $this->db->update("payment",$data,array("id"=>$pay_id));
                }
                 if($text!=""){
	                $fh=fopen("./orders.txt","a");
	                fwrite($fh,$text);
	                fclose($fh);
	            }
                if($res){
                	$this->session->set_flashdata("msg","Payment Successfully !!");
        			redirect('admin/sales/orders');

                }else{
					$this->session->set_flashdata("err_msg","Payment Not Complete !!");
					redirect('admin/sales/orders');

				}
			
		}
	}

	public function sendtoshiprocket(){
		$idata=$this->input->post();
		// Array ( [order_status] => 3 [weight] => 50 [length] => 20 [breath] => 20 [height] => 20 [pickup_location] => Primary [order_iid] => 63 )
		$tokenrocket=$this->Account_model->getshiprockettoken();
		// print_r($tokenrocket);die;
        // echo PRE;
		// $data['orderlist'] = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.id'=>$idata['order_iid']), 'single');
		// $data['orderdetails'] = $this->Master_model->getall_orderdata_detail(array('t1.status'=>'1','t1.order_id'=>$idata['order_iid']),'all');
		// $data['current_delivery'] = $this->Master_model->current_delivery(array('t1.order_id'=>$idata['order_iid']));

		$orderlist = $this->Master_model->getall_orderdata(array('t1.status' => '1','t1.id'=>$idata['order_iid']), 'single');
		$orderdetails = $this->Master_model->getall_orderdata_detail(array('t1.status'=>'1','t1.order_id'=>$idata['order_iid']),'all');
		$current_delivery= $this->Master_model->current_delivery(array('t1.order_id'=>$idata['order_iid']));
		$qry=$this->db->update('order',array('delivery_status'=>$idata['order_status']),array('id'=>$idata['order_iid']));
		// echo $this->db->last_query();die;
		// echo PRE;
		// print_r($data);die;

		// [id] => 45
		// [order_id] => 62
		// [order_no] => ORDER-29468501
		// [batch_no] => 
		// [cat_id] => 0
		// [pid] => 26
		// [pcode] => PROD-71025396
		// [product_name] => test
		// [attr_id] => 1
		// [attr_value] => "1"
		// [attr_value_name] => 100 gm
		// [quantity] => 2
		// [shop_id] => 1
		// [price] => 567.00
		// [mrp] => 5464.00
		// [discount] => 89.6
		// [delivery_charge] => 23
		// [rv] => 0.00
		// [pv] => 0.00
		// [profit] => 0.00
		// [added_on] => 2023-02-24 12:58:35
		// [status] => 1
		// [productname] => test
         $products="";
         $total_amt=0;
        foreach($orderdetails as $vvl){
			$gst_rate=$vvl['gst_rate'] * 100;
			$products.='{"name":"'.$vvl['product_name'].'","sku":"'.$vvl['attr_value_name'].'","units":'.(int)$vvl['quantity'].',"discount":"'.(string)($vvl['mrp'] - $vvl['price']).'","tax": "'.$gst_rate.'","hsn":""}';
				  
			$oproduct[]=array(
				"name"=>$vvl['product_name'],
				"sku"=>$vvl['attr_value_name'],
				"units"=>(int)$vvl['quantity'],
				"selling_price"=>(string)round($vvl['mrp']),
				"discount"=> (string)($vvl['mrp'] - $vvl['price']),
				"tax"=>$gst_rate,
				"hsn"=>""
			);
			$total_amt= $total_amt + (round($vvl['price']) * $vvl['quantity']) ;
			// print_r(json_encode($oproduct));die;
			
			// "name": "Gold 24",
			// "sku": "Blended Spices",
			// "units": 1,
			// "selling_price": "249",
			// "discount": "",
			// "tax": "",
			// "hsn": 441122

        }
		// print_r($products);die;
		// $mm=array("order_items"=> '.$products.' ,
		
		$products=json_encode($oproduct,true);
		// print_r(json_encode(array('detail'=>$products)));die;
		// print_r($products);die;

		$todaydate=date('Y-m-d H:i');
		$curl = curl_init();
		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/settings/company/pickup',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'Authorization: Bearer '.$tokenrocket,
		),
		));

		$response = curl_exec($curl);
		$adata=json_decode($response,true);
		$pickup=$adata['data']['shipping_address'];
		$addressresell=array();
		foreach($pickup as $vll){
			if($vll['pickup_location'] == $idata['pickup_location']){
				$addressresell=$vll;
				break;
				// "id": 3366141,
                // "pickup_location": "Primary",
                // "address_type": null,
                // "address": "ranchi",
                // "address_2": "ranchi",
                // "updated_address": false,
                // "old_address": "",
                // "old_address2": "",
                // "city": "Bokaro",
                // "state": "Jharkhand",
                // "country": "India",
                // "pin_code": "825102",
                // "email": "manoharkumarmahto123@gmail.com",
                // "is_first_mile_pickup": 0,
                // "phone": "6204133279",
                // "name": "Manohar",
                // "company_id": 3285046,
                // "gstin": null,
                // "vendor_name": null,
                // "status": 2,
                // "phone_verified": 1,
                // "lat": null,
                // "long": null,
                // "open_time": null,
                // "close_time": null,
                // "warehouse_code": null,
                // "alternate_phone": null,
                // "rto_address_id": null,
                // "lat_long_status": 0,
                // "new": 1,
                // "associated_rto_address": null
			}
		}

		// payment_status
		if($orderlist['payment_method']=='0'){
          $mode="COD";
		}elseif($orderlist['payment_method']=='1'){
		  $mode="Prepaid";
		}
		$curl = curl_init();

		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"order_id": "'.$orderlist['order_no'].'",
		"order_date": "'.$todaydate.'",
		"pickup_location": "'.$idata['pickup_location'].'",
		"channel_id": "",
		"comment": "Reseller: '.$addressresell['name'].'",
		"billing_customer_name": "'.$orderlist['custname'].'",
		"billing_last_name": "",
		"billing_address": "'.$orderlist['delivery_address'].'",
		"billing_address_2": "",
		"billing_city": "'.$orderlist['cust_district'].'",
		"billing_pincode": "'.$orderlist['delivery_pincode'].'",
		"billing_state": "'.$orderlist['cust_state'].'",
		"billing_country": "India",
		"billing_email": "'.$orderlist['custemail'].'",
		"billing_phone": "'.$orderlist['delivery_mobileno'].'",
		"shipping_is_billing": true,
		"shipping_customer_name": "",
		"shipping_last_name": "",
		"shipping_address": "",
		"shipping_address_2": "",
		"shipping_city": "",
		"shipping_pincode": "",
		"shipping_country": "",
		"shipping_state": "",
		"shipping_email": "",
		"shipping_phone": "",


		"order_items": '.$products.', 
		"payment_method": "'.$mode.'",
		"shipping_charges": 0,
		"giftwrap_charges": 0,
		"transaction_charges": 0,
		"total_discount": 0,
		"sub_total": '.(int)$total_amt.',
		"length": '.$idata['length'].',
		"breadth": '.$idata['breath'].',
		"height": '.$idata['height'].',
		"weight": '.$idata['weight'].'
		}',
		CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'Authorization: Bearer '.$tokenrocket
		),
		));

		
        // foreach($orderdetails as $vvl){
		// 	$oproduct[]=array(
		// 		'name'=>$vvl['product_name'],
		// 		'sku'=>$vvl['attr_value_name'],
		// 		'units'=>(int)$vvl['quantity'],
		// 		'selling_price'=>(string)round($vvl['price']),
		// 		'discount'=> (string)($vvl['mrp'] - $vvl['price']),
		// 		'tax'=>'18',
		// 		'hsn'=>''
		// 	);

		// print_r()
		// [weight] => 50 [length] => 20 [breath] => 20 [height] => 20
		$response = curl_exec($curl);
		$resp=json_decode($response,true);
		// echo PRE;
		// print_r($resp);die;
		// {"order_id":327724238,"shipment_id":327102301,"status":"NEW","status_code":1,"onboarding_completed_now":0,"awb_code":"","courier_company_id":"","courier_name":""}

		curl_close($curl);
		// echo $response;

		if(!empty($resp['order_id'])){
			$this->db->update('order',array('rorder_id'=>$resp['order_id'],'rshipment_id'=>$resp['shipment_id'],'rstatus'=>$resp['status'],'rstatus_code'=>$resp['status_code']),array('id'=>$idata['order_iid']));
			$this->session->set_flashdata("msg","Order sent to shiprocket pannel !!");
			redirect('admin/sales/orderproducts/'.$idata['order_iid']);

		}else{
			$this->session->set_flashdata("err_msg","Order not sent to Shiproket Pannel, ".$resp['message']." !!");
			redirect('admin/sales/orderproducts/'.$idata['order_iid']);

		}




		
		
	


		// $rdate['token'];die;

		// {"id":3392465,"first_name":"API","last_name":"USER","email":"info@littlechilies.com",
		// 	"company_id":3108811,"created_at":"2023-03-17 16:37:49",
		// 	"token":"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjMzOTI0NjUsImlzcyI6Imh0dHBzOi8vYXBpdjIuc2hpcHJvY2tldC5pbi92MS9leHRlcm5hbC9hdXRoL2xvZ2luIiwiaWF0IjoxNjc5OTIwMTM4LCJleHAiOjE2ODA3ODQxMzgsIm5iZiI6MTY3OTkyMDEzOCwianRpIjoiMWJkZEhPVDFHZjBSbU5ZaiJ9.LZDfy-1XxMWV90LSjLotxwYc1QL_07s3x2WCcfJErCw"}



		
	}

	

}