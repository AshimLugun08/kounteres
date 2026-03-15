<?php
if (isset($_SESSION['userdetails'])) {
  $userdata = $_SESSION['userdetails'];
  $userid = $userdata['id'];
  $this->db->select('*');
  $this->db->from('order');
  $this->db->order_by('id', 'DESC');
  $this->db->where('cust_id', $userid);
  // $this->db->where('status', 1);
  // $this->db->or_where_in('status', array(2, 3, 4));
  $query = $this->db->get();

  // print_r($this->db->last_query());die;
  $orders = $query->result_array();
  //   echo PRE;
  //   print_r($orders); die;
  // $orders = $this->db->order_by('id','DESC')->get_where('order',array('cust_id'=>$userid,'status'=>1))->or_where(array('status'=>2))->or_where(array('status'=>3))->result_array();
  // echo "<pre>";
  // print_r($orders);die;


  $orders_his = $this->db->order_by('id', 'DESC')->get_where('order', array('cust_id' => $userid, 'status' => 4))->result_array();
}

?>
<style type="text/css">
  .nav {
    display: flex;
    flex-wrap: wrap;
    padding-left: 0;
    margin-bottom: 0;
    list-style: none;
    flex-direction: row;
    justify-content: space-around;
  }


  .ordercard {
    background-color: white;
    border-radius: 20px;
    border: 1px solid #e9e9e9;
  }


  .nav-tabs .nav-link:focus,
  .nav-tabs .nav-link:hover {
    border-color: #faf7f2 #faf7f2 #e1e1e1;
    isolation: isolate;
  }

  .about-area {
    margin-top: 110px;
    padding: 32px 0px;
  }

  /* @media (max-width: 430px) {
    .about-area {
      display: none;
    }

    .order-image {
      border-radius: 10px;
      height: 65px !important;
      width: 65px !important;
    }

    .cartdetails {
      display: none !important;
    }
  } */
  #myorder_page {
      display: none !important;
    }

  @media (min-width: 430px) {
    #myorder_page {
      min-height: auto !important;
      /* display: block !important; */
    }

    .about-area {
      margin-top: 50px !important;
    }
  }
</style>

<style>
  .tab-container {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
  }

  .tab {
    padding: 10px 20px;
    margin: 0 5px;
    cursor: pointer;
    background: #ffffff;
    border: 1px solid #eaeaea;
    border-radius: 5px;
    font-weight: bold;
    color: #333;
    transition: background-color 0.3s ease;
  }

  .tab.active {
    background: #ec3f57;
    color: white;
  }

  .tab-content {
    display: none;
  }

  .tab-content.active {
    display: block;
  }

  .order-card {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    padding: 15px;
    margin-bottom: 20px;
    transition: box-shadow 0.3s ease;
  }

  .order-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  .order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 10px;
    margin-bottom: 10px;
  }

  .order-header h5 {
    margin: 0;
    font-size: 16px;
    font-weight: bold;
    color: #333;
  }

  .order-header span {
    font-size: 14px;
    color: #666;
  }

  .order-details {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .order-image {
    border-radius: 8px;
    height: 80px;
    width: 80px;
    object-fit: cover;
    border: 1px solid #eaeaea;
  }

  .order-info {
    flex: 1;
  }

  .order-info p {
    margin: 0;
    font-size: 14px;
    color: #555;
  }

  .order-info p span {
    font-weight: bold;
    color: #333;
  }

  .order-actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
  }

  .btn-primary {
    background-color: #2874f0;
    color: white;
    font-weight: bold;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .btn-primary:hover {
    background-color: #0056b3;
  }

  .btn-secondary {
    background-color: #ff4d4d;
    color: white;
    font-weight: bold;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .btn-secondary:hover {
    background-color: #e60000;
  }

  @media (max-width: 430px) {

    #myorder_page {
      display: block !important;
    }
    .order-card {
      padding: 10px;
    }

    .order-image {
      height: 60px;
      width: 60px;
    }

    .order-info p {
      font-size: 12px;
    }

    .btn-primary,
    .btn-secondary {
      padding: 6px 10px;
      font-size: 12px;
    }

    .about-area {
      display: none !important;
    }
  }
</style>

<div id="myorder_page" style="min-height: 76vh;">
  <h3 style="padding: 0px 23px; font-size: medium; font-weight: 700; padding-bottom:13px">
    <a href="<?php echo base_url('website/profile'); ?>"><i class="fas fa-arrow-left"></i></a> &nbsp;&nbsp;
    <span>Order History</span>
  </h3>



  <div class="container">
    <!-- <h3 style="font-weight: bold; margin-bottom: 20px;">My Orders</h3> -->
    <div class="tab-container">
      <div class="tab active" onclick="showTab('active-orders1')" style="padding: 8px 14px; font-size: x-small;">Upcoming Orders</div>
      <div class="tab" onclick="showTab('cancelled-orders2')" style="padding: 8px 14px; font-size: x-small;">Cancelled Orders</div>
      <div class="tab" onclick="showTab('completed-orders3')" style="padding: 8px 14px; font-size: x-small;">Completed Orders</div>
    </div>


    <div id="active-orders1" class="tab-content active d-block" style="padding: 0px 30px;">

      <?php
      $hasActiveOrders = false;
      foreach ($orders as $order) :
        if ($order['delivery_status'] < 4 && $order['status'] != 0) :
          $hasActiveOrders = true;
      ?>
          <?php
          $orderedprod = $this->db->get_where('order_product', ['order_id' => $order['id']])->row_array();
          if (!empty($orderedprod)) {
            $prodData = $this->db->get_where('product', ['id' => $orderedprod['pid']])->row_array();
            $product_img = json_decode($prodData['product_image'])[0];
          }
          ?>
          <div class="order-card row" style="background:#EFEFF0; box-shadow: none; margin-bottom: 10px; padding: 13px;" onclick="window.location.href='<?= base_url('admin/waybill/' . $order['id']); ?>'">
            <div class="col-2" style="padding: 0px;">
              <img src="<?= base_url($product_img ?? 'web_assets/img/icon/white-image.png'); ?>" class="order-image">
            </div>
            <div class="col-10">
              <p style="font-size: 12px; font-weight: bolder; margin: 0px 0px 5px 0px;"><?= $prodData['product_name'] ?? 'N/A'; ?></p>
              <p style="font-size: 12px; font-weight: normal; margin: 0px 0px 5px 0px;">₹ <?= $order['order_total']; ?></p>
              <p style="font-size: 10px; font-weight: bolder; margin: 0px 0px 5px 0px;"><?= $order['added_on']; ?></p>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>

      <?php if (!$hasActiveOrders) : ?>
        <div style="text-align: center; padding: 50px 20px;">
          <img src="<?= base_url('assets/app/empty_order.png'); ?>" alt="No Orders" style="width: 150px; margin-bottom: 20px;">
          <h3 style="font-weight: bold; color: #555;">No Orders Found</h3>
          <p style="color: #777;">You currently have no active orders. Explore our products and place your first order!</p>
          <a href="<?= base_url('/'); ?>" class="btn-primary" style="padding: 10px 20px; margin-top: 20px;">Shop Now</a>
        </div>
      <?php endif; ?>
    </div>

    <div id="cancelled-orders2" class="tab-content d-none" style="padding: 0px 30px;">
      <?php
      $hasActiveOrders = false;
      foreach ($orders as $order) :
        if ($order['status'] == 0) :
          $hasActiveOrders = true;
      ?>
          <?php
          $orderedprod = $this->db->get_where('order_product', ['order_id' => $order['id']])->row_array();
          if (!empty($orderedprod)) {
            $prodData = $this->db->get_where('product', ['id' => $orderedprod['pid']])->row_array();
            $product_img = json_decode($prodData['product_image'])[0];
          }
          ?>
          <div class="order-card row" style="background:#EFEFF0; box-shadow: none; margin-bottom: 10px; padding: 13px;" onclick="window.location.href='<?= base_url('admin/waybill/' . $order['id']); ?>'">
            <div class="col-2" style="padding: 0px;">
              <img src="<?= base_url($product_img ?? 'web_assets/img/icon/white-image.png'); ?>" class="order-image">
            </div>
            <div class="col-10">
              <p style="font-size: 12px; font-weight: bolder; margin: 0px 0px 5px 0px;"><?= $prodData['product_name'] ?? 'N/A'; ?></p>
              <p style="font-size: 12px; font-weight: normal; margin: 0px 0px 5px 0px;">₹ <?= $order['order_total']; ?></p>
              <p style="font-size: 10px; font-weight: bolder; margin: 0px 0px 5px 0px;"><?= $order['added_on']; ?></p>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>

      <?php if (!$hasActiveOrders) : ?>
        <div style="text-align: center; padding: 50px 20px;">
          <img src="<?= base_url('assets/app/empty_order.png'); ?>" alt="No Orders" style="width: 150px; margin-bottom: 20px;">
          <h3 style="font-weight: bold; color: #555;">No Orders Found</h3>
          <p style="color: #777;">You currently have no active orders. Explore our products and place your first order!</p>
          <a href="<?= base_url('/'); ?>" class="btn-primary" style="padding: 10px 20px; margin-top: 20px;">Shop Now</a>
        </div>
      <?php endif; ?>
    </div>

    <div id="completed-orders3" class="tab-content d-none" style="padding: 0px 30px;">
      <?php
      $hasActiveOrders = false;
      foreach ($orders as $order) :
        if ($order['delivery_status'] == 4 && $order['status'] != 0) :
          $hasActiveOrders = true;
      ?>
          <?php
          $orderedprod = $this->db->get_where('order_product', ['order_id' => $order['id']])->row_array();
          if (!empty($orderedprod)) {
            $prodData = $this->db->get_where('product', ['id' => $orderedprod['pid']])->row_array();
            $product_img = json_decode($prodData['product_image'])[0];
          }
          ?>
          <div class="order-card">
            <div class="order-header">
              <h5>Order #<?= $order['order_no']; ?></h5>
              <span><?= date('d M Y, h:i A', strtotime($order['added_on'])); ?></span>
            </div>
            <div class="order-details">
              <img src="<?= base_url($product_img ?? 'web_assets/img/icon/white-image.png'); ?>" class="order-image">
              <div class="order-info">
                <p><span>Product:</span> <?= $prodData['product_name'] ?? 'N/A'; ?></p>
                <p><span>Total:</span> ₹<?= $order['order_total']; ?></p>
                <p><span>Status:</span> <span style="color: green;"><?= $order['delivery_status'] == 4 ? "Order Delivered" : ''; ?></span></p>
              </div>
            </div>
            <div class="order-actions" style="justify-content: end;">
              <div>
                <a href="<?= base_url('website/orderplaced/' . $order['id']); ?>" class="btn-primary">View Details</a>
                <!--<a href="<?= base_url('website/cancel_order/' . $order['id']); ?>" class="btn-secondary">Cancel Order</a>-->
              </div>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>

      <?php if (!$hasActiveOrders) : ?>
        <div style="text-align: center; padding: 50px 20px;">
          <img src="<?= base_url('assets/app/empty_order.png'); ?>" alt="No Orders" style="width: 150px; margin-bottom: 20px;">
          <h3 style="font-weight: bold; color: #555;">No Orders Found</h3>
          <p style="color: #777;">You currently have no active orders. Explore our products and place your first order!</p>
          <a href="<?= base_url('/'); ?>" class="btn-primary" style="padding: 10px 20px; margin-top: 20px;">Shop Now</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

</div>


<!-- about Area Start-->
<section class="about-area" style="min-height: 50rem; background: #f3f4f6;">
  <div class="container">


    <div class="container">
      <!-- <h3 style="font-weight: bold; margin-bottom: 20px;">My Orders</h3> -->
      <div class="tab-container">
        <div class="tab active" onclick="showTab('active-orders')">Upcoming Orders</div>
        <div class="tab" onclick="showTab('cancelled-orders')">Cancelled Orders</div>
        <div class="tab" onclick="showTab('completed-orders')">Completed Orders</div>
      </div>

      <div id="active-orders" class="tab-content active">
        <?php
        $hasActiveOrders = false;
        foreach ($orders as $order) :
          if ($order['delivery_status'] < 4 && $order['status'] != 0) :
            $hasActiveOrders = true;
        ?>
            <?php
            $orderedprod = $this->db->get_where('order_product', ['order_id' => $order['id']])->row_array();
            if (!empty($orderedprod)) {
              $prodData = $this->db->get_where('product', ['id' => $orderedprod['pid']])->row_array();
              $product_img = json_decode($prodData['product_image'])[0];
            }
            ?>
            <div class="order-card">
              <div class="order-header">
                <h5>Order #<?= $order['order_no']; ?></h5>
                <span><?= date('d M Y, h:i A', strtotime($order['added_on'])); ?></span>
              </div>
              <div class="order-details">
                <img src="<?= base_url($product_img ?? 'web_assets/img/icon/white-image.png'); ?>" class="order-image">
                <div class="order-info">
                  <p><span>Product:</span> <?= $prodData['product_name'] ?? 'N/A'; ?></p>
                  <p><span>Total:</span> ₹<?= $order['order_total']; ?></p>
                  <p><span>Status:</span> <?= $order['delivery_status'] == 1 ? "Order Placed" : ($order['delivery_status'] == 2 ? "In Preparation" : "Out for Delivery"); ?></p>
                </div>
              </div>
              <div class="order-actions" style="justify-content: end;">
                <div>
                  <a href="<?= base_url('website/orderplaced/' . $order['id']); ?>" class="btn-primary">View Details</a>
                  <!-- <a href="<?= base_url('website/cancel_order/' . $order['id']); ?>" class="btn-secondary">Cancel Order</a> -->
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!$hasActiveOrders) : ?>
          <div style="text-align: center; padding: 50px 20px;">
            <img src="<?= base_url('assets/app/empty_order.png'); ?>" alt="No Orders" style="width: 150px; margin-bottom: 20px;">
            <h3 style="font-weight: bold; color: #555;">No Orders Found</h3>
            <p style="color: #777;">You currently have no active orders. Explore our products and place your first order!</p>
            <a href="<?= base_url('/'); ?>" class="btn-primary" style="padding: 10px 20px; margin-top: 20px;">Shop Now</a>
          </div>
        <?php endif; ?>
      </div>

      <div id="cancelled-orders" class="tab-content">
        <?php
        $hasActiveOrders = false;
        foreach ($orders as $order) :
          if ($order['status'] == 0) :
            $hasActiveOrders = true;
        ?>
            <?php
            $orderedprod = $this->db->get_where('order_product', ['order_id' => $order['id']])->row_array();
            if (!empty($orderedprod)) {
              $prodData = $this->db->get_where('product', ['id' => $orderedprod['pid']])->row_array();
              $product_img = json_decode($prodData['product_image'])[0];
            }
            ?>
            <div class="order-card">
              <div class="order-header">
                <h5>Order #<?= $order['order_no']; ?></h5>
                <span><?= date('d M Y, h:i A', strtotime($order['added_on'])); ?></span>
              </div>
              <div class="order-details">
                <img src="<?= base_url($product_img ?? 'web_assets/img/icon/white-image.png'); ?>" class="order-image">
                <div class="order-info">
                  <p><span>Product:</span> <?= $prodData['product_name'] ?? 'N/A'; ?></p>
                  <p><span>Total:</span> ₹<?= $order['order_total']; ?></p>
                  <p><span>Status:</span> <span style="color:red"> <?= $order['status'] == 0 ? "Cancelled Order" : ''; ?></span></p>
                </div>
              </div>
              <div class="order-actions" style="justify-content: end;">
                <div>
                  <a href="<?= base_url('website/orderplaced/' . $order['id']); ?>" class="btn-primary">View Details</a>
                  <!--<a href="<?= base_url('website/cancel_order/' . $order['id']); ?>" class="btn-secondary">Cancel Order</a>-->
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!$hasActiveOrders) : ?>
          <div style="text-align: center; padding: 50px 20px;">
            <img src="<?= base_url('assets/app/empty_order.png'); ?>" alt="No Orders" style="width: 150px; margin-bottom: 20px;">
            <h3 style="font-weight: bold; color: #555;">No Orders Found</h3>
            <p style="color: #777;">You currently have no active orders. Explore our products and place your first order!</p>
            <a href="<?= base_url('/'); ?>" class="btn-primary" style="padding: 10px 20px; margin-top: 20px;">Shop Now</a>
          </div>
        <?php endif; ?>
      </div>

      <div id="completed-orders" class="tab-content">
        <?php
        $hasActiveOrders = false;
        foreach ($orders as $order) :
          if ($order['delivery_status'] == 4 && $order['status'] != 0) :
            $hasActiveOrders = true;
        ?>
            <?php
            $orderedprod = $this->db->get_where('order_product', ['order_id' => $order['id']])->row_array();
            if (!empty($orderedprod)) {
              $prodData = $this->db->get_where('product', ['id' => $orderedprod['pid']])->row_array();
              $product_img = json_decode($prodData['product_image'])[0];
            }
            ?>
            <div class="order-card">
              <div class="order-header">
                <h5>Order #<?= $order['order_no']; ?></h5>
                <span><?= date('d M Y, h:i A', strtotime($order['added_on'])); ?></span>
              </div>
              <div class="order-details">
                <img src="<?= base_url($product_img ?? 'web_assets/img/icon/white-image.png'); ?>" class="order-image">
                <div class="order-info">
                  <p><span>Product:</span> <?= $prodData['product_name'] ?? 'N/A'; ?></p>
                  <p><span>Total:</span> ₹<?= $order['order_total']; ?></p>
                  <p><span>Status:</span> <span style="color: green;"><?= $order['delivery_status'] == 4 ? "Order Delivered" : ''; ?></span></p>
                </div>
              </div>
              <div class="order-actions" style="justify-content: end;">
                <div>
                  <a href="<?= base_url('website/orderplaced/' . $order['id']); ?>" class="btn-primary">View Details</a>
                  <!--<a href="<?= base_url('website/cancel_order/' . $order['id']); ?>" class="btn-secondary">Cancel Order</a>-->
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!$hasActiveOrders) : ?>
          <div style="text-align: center; padding: 50px 20px;">
            <img src="<?= base_url('assets/app/empty_order.png'); ?>" alt="No Orders" style="width: 150px; margin-bottom: 20px;">
            <h3 style="font-weight: bold; color: #555;">No Orders Found</h3>
            <p style="color: #777;">You currently have no active orders. Explore our products and place your first order!</p>
            <a href="<?= base_url('/'); ?>" class="btn-primary" style="padding: 10px 20px; margin-top: 20px;">Shop Now</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<script>
  function showTab(tabId) {
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => {
      content.classList.remove('d-block');
      content.classList.add('d-none');
    });

    // Show the selected tab content
    const activeTab = document.getElementById(tabId);
    if (activeTab) {
      activeTab.classList.remove('d-none');
      activeTab.classList.add('d-block');
    }

    // Remove 'active' class from all tab buttons
    const tabButtons = document.querySelectorAll('.tab');
    tabButtons.forEach(tab => tab.classList.remove('active'));

    // Add 'active' to the clicked tab button
    event.target.classList.add('active');
  }
</script>
<!-- about Area End -->