<?php
if (isset($_SESSION['userdetails'])) {
  $userdata = $_SESSION['userdetails'];
  $userid = $userdata['id'];
  $orderdetails = $this->db->get_where('order', array('cust_id' => $userid, 'id' => $orderid))->row_array();
} else {
  echo "<script>alert('Please Login');</script>";
  header("Location: " . base_url('website/index'));
}



$allorderprod = $this->db->get_where('order_product', array('order_id' => $orderid))->result_array();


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

  .imgSize {
    border-radius: 50px;
    height: 40px;
    width: 40px;
    margin: 10px 15px 30px 0px;
  }

  .reviewbuttonsize {
    font-size: 12px;
    border-radius: 5px;
    background-color: #00a200;
    color: white;
    border: transparent;
  }

  .sideimg {
    margin: 10px 10px 10px 10px;
    border-radius: 5px;
  }

  .reviewbtnsty {
    border: 1px solid ainsboro;
    border-radius: 4px;
  }

  .modal-footer {
    display: flex;
    flex-wrap: wrap;
    flex-shrink: 0;
    align-items: center;
    justify-content: space-around;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
  }

  .textboxdesign {
    width: 100%;
  }
  @media (max-width:430px){
    .about-area{
      min-height: 37rem !important;
    }
  }


  <?php  //  echo base_url($userdata['id']);die;   
  ?>
</style>
<!-- about Area Start-->
<section class="about-area py-5" style="background-color: #f8f9fa; min-height: 60rem; display: flex; justify-content: center; align-items: center;">
  <div class="container">
    <div class="card shadow-sm p-4">
      <div class="d-flex align-items-center">
        <img src="<?php echo !empty($userdata['img_path']) ? base_url($userdata['img_path']) : base_url('/assets/images/default_image.png'); ?>" class="rounded-circle" width="60" height="60" alt="User Image">
        <div class="ms-3">
          <h6 class="mb-0"> <?= $userdata['name']; ?> </h6>
          <p class="text-muted small mb-0"> <?= $userdata['email']; ?> </p>
        </div>
      </div>

      <div class="mt-3">
        <h6 class="fw-bold">Delivery Address</h6>
        <p class="text-muted small"> <?= $orderdetails['delivery_address']; ?> </p>
      </div>

      <div class="mt-2">
        <h6 class="fw-bold">Payment Method</h6>
        <p class="text-muted small"> <?= $orderdetails['payment_method'] == 1 ? "Online" : "Cash on Delivery"; ?> </p>
      </div>
    </div>

    <?php foreach ($allorderprod as $order) : ?>
      <?php $prodData = $this->db->get_where('product', ['id' => $order['pid']])->row_array(); ?>
      <div class="card mt-3 shadow-sm p-3">
        <div class="row align-items-center">
          <div class="col-3">
            <?php $product_image = json_decode($prodData['product_image']); ?>
            <img src="<?= !empty($product_image) ? base_url($product_image[0]) : base_url('web_assets/img/default-product.png'); ?>" class="img-fluid rounded" alt="Product Image">
          </div>
          <div class="col-6">
            <h6 class="mb-1"> <?= $prodData['product_name']; ?> </h6>
            <p class="text-muted small"> <?= $order['quantity']; ?> Items - <b>₹ <?= $order['price']; ?></b></p>
          </div>
          <div class="col-3 text-end">
            <button class="btn btn-sm btn-primary" data-prodid="<?= $order['pid']; ?>" data-bs-toggle="modal" data-bs-target="#exampleModalreview" style="font-size: smaller; height: auto; line-height: normal; padding: 2px 9px;">Rate Us</button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Review Modal -->
<!-- <div class="modal fade" id="exampleModalreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Share Your Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?= base_url('/assets/images/default_image.png'); ?>" class="rounded-circle" width="100" height="100">
                <h6 class="mt-2"> <?= $userdata['name']; ?> </h6>
                <p class="text-muted small"> <?= date("d M, Y, g:i a"); ?> </p>
                
                <input type="hidden" id="product_id">
                <div class="mb-3">
                    <i class="fa fa-star text-muted" id="rate1"></i>
                    <i class="fa fa-star text-muted" id="rate2"></i>
                    <i class="fa fa-star text-muted" id="rate3"></i>
                    <i class="fa fa-star text-muted" id="rate4"></i>
                    <i class="fa fa-star text-muted" id="rate5"></i>
                </div>
                <textarea class="form-control" placeholder="Your comments..." rows="3"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Not Now</button>
                <button type="button" class="btn btn-danger" id="submitreviews">Submit Review</button>
            </div>
        </div>
    </div>
</div> -->

<!-- Modal -->
<div class="modal fade" id="exampleModalreview" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Share Your Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <!-- <form action="<?= base_url('website/rating'); ?>" method="POST"> -->
      <form method="">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <center>
                <img src="<?= base_url('/assets/images/default_image.png'); ?>" width="50%" style="max-width: 150px;max-height: 150px;border-radius: 150px;">
              </center>
            </div>
            <center>
              <p class="center h6" style="text-transform: capitalize;"> <?= $userdata['name'];  ?> </p>
            </center>
            <center> <span style="font-size: 10px;color: #000000;"> <?php echo date("d M, Y, g:i a ");  ?> </span> </center>
          </div>
          <div class="row">
            <input type="hidden" name="cuserid" id="cuserid" value="<?= $userdata['id'];  ?>">
            <input type="hidden" name="name" id="cname" value="<?= $userdata['name'];  ?>">
            <input type="hidden" name="rate" id="rated" value="">
            <input type="hidden" name="product_id" id="product_id" value="">
            <div class="form-group rounded-lg" style="font-size: 24px; text-align: center;">
              <i class="fa fa-star" id="rate1"> </i>
              <i class="fa fa-star" id="rate2"> </i>
              <i class="fa fa-star" id="rate3"> </i>
              <i class="fa fa-star" id="rate4"> </i>
              <i class="fa fa-star" id="rate5"> </i>
            </div>
            <div class="form-group rounded-lg">
              <textarea class="textboxdesign" required name="comment" rows="3" placeholder="Additional Comments !!"> </textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="reviewbtnsty" style="background-color: #ffffff;color: gray;" data-bs-dismiss="modal">Not Now</button>
          <button type="button" class="reviewbtnsty" id="submitreviews" style="background-color: #b60000;color: #ffffff;">Submit Review</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>





<script>
  $(document).ready(function() {
    $('.reviwegetid').click(function() {
      $('#product_id').val($(this).data('prodid'));
    });

    $('.fa-star').click(function() {
      let rating = $(this).index() + 1;
      $('.fa-star').removeClass('text-warning').addClass('text-muted');
      $('.fa-star:lt(' + rating + ')').removeClass('text-muted').addClass('text-warning');
    });

    $('#submitreviews').click(function() {
      alert("Review Submitted!");
      location.reload();
    });
  });

  $(document).ready(function() {

    $('body').on('click', '#submitreviews', function() {
      var cuserid = $('#cuserid').val();
      var name = $('#cname').val();
      var rate = $('#rated').val();
      var product_id = $('#product_id').val();
      var comment = $('#comment').val();
      if (rate != '' && comment != '') {
        $.ajax({
          url: "<?= base_url('website/rating'); ?>",
          type: "POST",
          data: {
            cuserid: cuserid,
            name: name,
            rate: rate,
            product_id: product_id,
            comment: comment
          },
          success: function(data) {
            // alert(data);

            alert("Submited Your Review!!");
            location.reload(true);
          }
        });
      } else {
        if (rate == '') {
          alert("Please Select Your Rating!!");
        } else if (comment == '') {
          alert("Please Enter Your Review!!");
        }
      }

    });





    $('body').on('click', '.reviwegetid', function() {
      var prodid = $(this).data('prodid');
      $('#product_id').val(prodid);
    });


    $('body').on('click', '#rate1', function() {
      var rating = 1;
      $('#rated').val(rating);

      if (rating == 1) {
        $('#rate1').css('color', '#b60000');
        $('#rate2').css('color', 'gainsboro');
        $('#rate3').css('color', 'gainsboro');
        $('#rate4').css('color', 'gainsboro');
        $('#rate5').css('color', 'gainsboro');

      }

    });

    $('body').on('click', '#rate2', function() {
      var rating = 2;
      $('#rated').val(rating);
      if (rating == 2) {
        $('#rate1').css('color', '#b60000');
        $('#rate2').css('color', '#b60000');
        $('#rate3').css('color', 'gainsboro');
        $('#rate4').css('color', 'gainsboro');
        $('#rate5').css('color', 'gainsboro');
      }
    });

    $('body').on('click', '#rate3', function() {
      var rating = 3;
      $('#rated').val(rating);
      if (rating == 3) {
        $('#rate1').css('color', '#b60000');
        $('#rate2').css('color', '#b60000');
        $('#rate3').css('color', '#b60000');
        $('#rate4').css('color', 'gainsboro');
        $('#rate5').css('color', 'gainsboro');
      }


    });

    $('body').on('click', '#rate4', function() {
      var rating = 4;
      $('#rated').val(rating);
      if (rating == 4) {
        $('#rate1').css('color', '#b60000');
        $('#rate2').css('color', '#b60000');
        $('#rate3').css('color', '#b60000');
        $('#rate4').css('color', '#b60000');
        $('#rate5').css('color', 'gainsboro');
      }
    });

    $('body').on('click', '#rate5', function() {
      var rating = 5;
      $('#rated').val(rating);
      if (rating == 5) {
        $('#rate1').css('color', '#b60000');
        $('#rate2').css('color', '#b60000');
        $('#rate3').css('color', '#b60000');
        $('#rate4').css('color', '#b60000');
        $('#rate5').css('color', '#b60000');
      }
    });


    $('body').on('click', '#rate5', function() {
      var rating = 5;
      $('#rated').val(rating);
      if (rating == 5) {
        $('#rate1').css('color', '#b60000');
        $('#rate2').css('color', '#b60000');
        $('#rate3').css('color', '#b60000');
        $('#rate4').css('color', '#b60000');
        $('#rate5').css('color', '#b60000');
      }
    });





  });
</script>