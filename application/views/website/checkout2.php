<?php
  // echo "<pre>"; $addressdetails
  // print_r($cartdata);die;
  $userdetail = $this->session->userdata('userdetails');
  $added_offerdata = $this->session->userdata('added_offerdata');






  ?>
  <style type="text/css">
    .nav {
      display: flex;
      flex-wrap: wrap;
      padding-left: 0;
      margin-bottom: 0;
      list-style: none;
      justify-content: space-around;
    }

    #top_loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 0%;
      height: 4px;
      background: #f33d5a;
      /* Change color as needed */
      z-index: 9999;
      transition: width 0.3s ease-in-out, opacity 0.3s;
    }

    .cartdetails {
      display: none !important;
    }

    .checkout-area {
      display: block;
    }

    .mobile-checkout-area {
      display: none;
    }
  </style>

  <!-- bredcrumb Area Start-->
  <!-- <section class="breadcrumb-area">
    <div class="banner-bg-img"></div>
    <div class="banner-shape-1"><img src="<?= base_url('web_assets/img/banner/shape-1.png'); ?>" alt="img"></div>
    <div class="banner-shape-2"><img src="<?= base_url('web_assets/img/banner/shape-2.png'); ?>" alt="img"></div>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 align-self-center">
          <div class="banner-inner text-center">
            <h3> Checkout </h3>
            <h1> Delivery & Payment info </h1>
            <nav aria-label="breadcrumb">
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('website/index'); ?>"> Home </a></li>
                <li class="breadcrumb-item active" aria-current="page"> Checkout </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </section> -->
  <!-- bredcrumb Area End -->

  <style>
    @media(max-width:1024px) {
      .checkout_main {
        margin: 30px 0px;
      }
    }

    @media(max-width: 430px) {
      .checkout-area {
        margin-top: 0px !important;
        overflow: auto;
        display: none;
      }

      .mobile-checkout-area {
        display: block;
      }
    }
  </style>

  <!-- checkout area start -->
  <div id="top_loader"></div>
  <div class="checkout-area" style="margin-top: 100px;">
    <div class="container">
      <form class="default-form-wrap style-2" id="checkoutForm" action='<?php echo base_url('website/placeorder'); ?>' method="POST">
        <div class="row justify-content-center checkout_main">
          <div class="col-lg-7" style="margin: 15px 0px;">
            <div class="col-lg-12" style="background: #eb3e55; color: white;  border-top-left-radius: 8px; border-top-right-radius: 8px;">
              <h5 style="color: white; line-height: inherit; padding: 0px 20px;"> Delivery Location </h5>
            </div>
            <div class="col-lg-12" style="background: white; height: fit-content; box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px; border-bottom-right-radius: 8px; border-bottom-left-radius: 8px; padding: 34px;">
              <div class="bill-payment-wrap">
                <div class="row">
                  <div class="col-md-6">
                    <label style="margin:0px; margin-left: 5px;"> Name </label>
                    <div class="single-input-wrap" style="margin-bottom:0px">
                      <input type="text" name="name" class="form-control" style="background-color: white; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; height: auto; padding: 6px 30px;" placeholder="Your Name!!" value="<?php echo $customerdetails['name']; ?>" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label style="margin:0px; margin-left: 5px;"> Number </label>
                    <div class="single-input-wrap" style="margin-bottom:0px">
                      <input type="text" name="mobileno" id="mobileno" maxlength="10" minlength="10" class="form-control" style="background-color: white; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; height: auto; padding: 6px 30px;" placeholder="Mobile No!!" value="<?php echo $customerdetails['username']; ?>" readonly>
                    </div>
                  </div>

                  <style>
                    .nav-link.active {
                      background-color: #9f2e51 !important;
                    }

                    .select-option {
                      transition: all 0.3s ease-in-out;
                      cursor: pointer;
                      border-radius: 10px;
                      border: 2px solid transparent;
                    }

                    .select-option.active-card {
                      border-color: red;
                      background-color: #dc3545 !important;
                      color: red;
                    }

                    .select-option.active-card h6 {
                      color: white;
                    }

                    .select-option.active-card i {
                      color: white !important;
                    }
                  </style>

                  <div class="delivery_type row">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist" style="display: none;">
                      <input type="hidden" name="delivery_type" id="delivery_type" value="Delivery">
                      <li class="nav-item" role="presentation" style="width: 45%;">

                        <button class="nav-link active bg-danger delivery_type" data-order="Delivery" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" style="width:100%"> Delivery </button>
                      </li>
                      <li class="nav-item" role="presentation" style="width: 45%;">
                        <button class="nav-link  bg-danger delivery_type" data-order="pickup" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" style="width:100%" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Pickup </button>
                      </li>
                    </ul>

                    <script>
                      $('.delivery_type').click(function() {
                        // console.log($(this).attr('data-order'));
                        if ($(this).attr('data-order') != undefined) {
                          $('#delivery_type').val($(this).attr('data-order'));
                        }

                      });
                    </script>
                    <!-- <input type="hidden" name="delivery_type" id="clicked_pickup_delivery" value="Delivery"> -->
                    <div class="tab-content" id="pills-tabContent">
                      <div class="tab-pane fade " id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="row text-center" style="display: none;">
                          <div class="col-md-6">
                            <div class="card  border shadow-sm select-option active-card" style="cursor: pointer;">
                              <input type="radio" name="delivery_ordertype" id="pickup_now" checked class="d-none selectpickuptype" data-id="Pickup Now" value="Pickup Now">
                              <label for="pickup_now" class="form-check-label w-100 py-2" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom:auto; cursor: pointer;">
                                <i class="fa fa-truck fs-3 text-primary"></i>
                                <h6 class="mt-2">Pickup Now</h6>
                              </label>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="card border shadow-sm select-option" style="cursor: pointer;">
                              <input type="radio" name="delivery_ordertype" id="pickup_later" class="d-none selectpickuptype" data-id="Pickup Later" value="Pickup Later">
                              <label for="pickup_later" class="form-check-label w-100 py-2" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom:auto; cursor: pointer;">
                                <i class="fa fa-clock fs-3 text-warning"></i>
                                <h6 class="mt-2">Pickup Later</h6>
                              </label>
                            </div>
                          </div>
                        </div>
                        <script>
                          document.querySelectorAll(".select-option").forEach(card => {
                            card.addEventListener("click", function() {
                              document.querySelectorAll(".select-option").forEach(c => c.classList.remove("active-card"));
                              this.classList.add("active-card");
                              this.querySelector("input").checked = true;
                            });
                          });
                        </script>

                        <br>

                        <div class="row pickuplaterdateselect">
                          <div class="col-md-6 col-6">
                            <input type="date" name="laterdate" class="form-control">
                          </div>
                          <div class="col-md-6 col-6">
                            <input type="time" name="latertime" class="form-control">
                          </div>
                        </div>



                        <h6 class="mt-2">Pickup Address</h6>
                        <hr>
                        <p style="margin: 0px;padding: 0px;font-size: 15px;">Address :- <?php echo $shopdetails['shop_address'] . " , " . $shopdetails['districtname'] . "\n" . $shopdetails['statename'] . " - " . $shopdetails['pincode']; ?> </p>
                        <p style="margin: 0px;padding: 0px;font-size: 15px;">Contact No. :- <?php echo $shopdetails['mobile']; ?></p>
                      </div>
                      <div class="tab-pane fade show active" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="row text-center" style="display: none;">
                          <div class="col-md-6">
                            <div class="card border shadow-sm select-option active-card" data-target="order_now">
                              <input type="radio" name="delivery_ordertype" id="order_now" checked class="d-none selectordertype" data-id="Order Now" value="Order Now">
                              <label for="order_now" class="form-check-label w-100 py-2 d-flex justify-content-center align-items-center gap-2" style="margin-bottom: 0px; cursor:pointer;">
                                <i class="fa fa-shopping-cart fs-3 icon"></i>
                                <h6 class="mt-2">Order Now</h6>
                              </label>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="card border shadow-sm select-option" data-target="order_later">
                              <input type="radio" name="delivery_ordertype" id="order_later" class="d-none selectordertype" data-id="Order Later" value="Order Later">
                              <label for="order_later" class="form-check-label w-100 py-2 d-flex justify-content-center align-items-center gap-2" style="margin-bottom: 0px; cursor:pointer;">
                                <i class="fa fa-clock fs-3 icon"></i>
                                <h6 class="mt-2">Order Later</h6>
                              </label>
                            </div>
                          </div>
                        </div>
                        <script>
                          document.querySelectorAll(".select-option").forEach(card => {
                            card.addEventListener("click", function() {
                              document.querySelectorAll(".select-option").forEach(c => c.classList.remove("active-card"));
                              this.classList.add("active-card");
                              this.querySelector("input").checked = true;
                            });
                          });
                        </script>
                        <br>
                        <style>
                          .address-card {
                            border: 2px solid transparent;
                            transition: all 0.3s ease-in-out;
                            cursor: pointer;
                            box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px;
                          }

                          .address-card.active {
                            border-color: blue;
                            background-color: rgba(0, 0, 255, 0.1);
                          }

                          .delete-btn {
                            color: red;
                            cursor: pointer;
                          }

                          /* Ensures only 3 cards appear per row */
                          .address-container {
                            display: flex;
                            flex-wrap: wrap;
                            gap: 15px;
                            justify-content: center;
                          }

                          .address-container .card {
                            width: 48.5%;
                          }

                          @media (max-width: 768px) {
                            .address-container .card {
                              width: 100%;
                            }
                          }

                          /* @media(max-width:430px){
                          .address_card{
                            display: none;
                          }
                        } */
                        </style>
                        <div class="row orderlaterdateselect">
                          <div class="col-md-6 col-6">
                            <input type="date" name="laterdate" class="form-control">
                          </div>
                          <div class="col-md-6 col-6">
                            <input type="time" name="latertime" class="form-control">
                          </div>
                        </div>
                        <?php if (!empty($addressdetails)) { ?>
                          <div class="container mt-4 address_card">
                            <!-- <h5 style="background:#0a58ca; color:white; font-size:larger; margin-bottom:20px">Select Delivery Address</h5> -->

                            <!-- Address Cards Container -->
                            <!-- <div id="addressContainer" class="address-container"> -->
                            <!-- Default 3 Addresses -->
                            <!-- ?php foreach ($addressdetails as $key => $addre) { ?>
                                <div class="card address-card <?php if ($key == 0) { ?> active  <?php } ?> p-3" onclick="selectAddress(this)"> -->
                            <!-- <div class="d-flex justify-content-between">
                                    <h6>Address <?php echo $key + 1; ?></h6> -->
                            <!-- <i class="fas fa-trash delete-btn" onclick="removeAddress(event, this)"></i> -->
                            <!-- </div> -->
                            <!-- <p style="text-align: justify; margin: unset;"><strong>Mobile:</strong> <?php echo $addre['mobileNo']; ?>
                              <input type="hidden" class="card_mobile" value="<?php echo $addre['mobileNo']; ?>">
                            </p>
                            <?php $state = $this->db->get_where('area', array('id' => $addre['state'], 'status' => 1))->row_array(); ?>
                            <p style="text-align: justify; margin: unset;"><strong>State:</strong> <?php echo $state['name']; ?>
                              <input type="hidden" class="card_state" value="<?php echo $addre['state']; ?>">
                            </p>
                            <?php $district = $this->db->get_where('area', array('id' => $addre['district'], 'status' => 1))->row_array(); ?>
                            <p style="text-align: justify; margin: unset;"><strong>District:</strong> <?php echo $district['name']; ?>
                              <input type="hidden" class="card_district" value="<?php echo $addre['district']; ?>">
                            </p>
                            <p style="text-align: justify; margin: unset;"><strong>Address:</strong> <?php echo $addre['address']; ?>
                              <input type="hidden" class="card_address" value="<?php echo $addre['address']; ?>">
                            </p>
                            <p style="text-align: justify; margin: unset;"><strong>Pincode:</strong> <?php echo $addre['pincode']; ?>
                              <input type="hidden" class="card_pincode" value="<?php echo $addre['pincode']; ?>">
                            </p> -->
                            <!-- </div> -->

                            <script>
                              $(document).ready(function() {
                                // $('#state').val('<?php echo $addre['state']; ?>').change();

                                $('#state').val('<?php echo $addre['state']; ?>');
                                setTimeout(function() {
                                  $('#state').trigger('change');
                                  $('#delivery_district').val('<?php echo $addre['district']; ?>').trigger('change');
                                }, 100); // $('#state').trigger("change");
                                // setTimeout(function () {

                                //  }, 500); 

                                $('#pincode2').val('<?php echo $addre['pincode']; ?>');
                                $('#contact').val('<?php echo $addre['mobileNo']; ?>');
                                $('#address').val('<?php echo $addre['address']; ?>');
                              });
                            </script>
                          <?php } ?>

                          <!-- <div class="card address-card p-3" onclick="selectAddress(this)">
                            <div class="d-flex justify-content-between">
                              <h6>Address 2</h6>
                              <i class="fas fa-trash delete-btn" onclick="removeAddress(event, this)"></i>
                            </div>
                            <p style="text-align: justify; margin: unset;"><strong>Mobile:</strong> 9988776655</p>
                            <p style="text-align: justify; margin: unset;"><strong>State:</strong> Gujarat</p>
                            <p style="text-align: justify; margin: unset;"><strong>District:</strong> Ahmedabad</p>
                            <p style="text-align: justify; margin: unset;"><strong>Pincode:</strong> 380001</p>
                            <p style="text-align: justify; margin: unset;"><strong>Address:</strong> XYZ Colony, Sector 10</p>
                          </div> -->
                          </div>

                          <!-- More Button -->
                          <!-- <button type="button" id="moreBtn" class="btn btn-primary mt-3" style="height: auto; line-height: 36px; padding: 0 28px;">Show More</button> -->
                          <!-- </div> -->
                          <?php //} 
                          ?>
                          <!-- <a type="button" id="new_address_btn" style="font-weight:bolder">New Address +</a> -->
                          <script>
                            let selected_card = 0;



                            function removeAddress(event, icon) {
                              event.stopPropagation();
                              if (confirm("Are you sure you want to delete this address?")) {
                                icon.closest(".address-card").remove();
                              }
                            }

                            document.getElementById("moreBtn").addEventListener("click", function() {
                              const newAddresses = [{
                                  state: "Tamil Nadu",
                                  district: "Chennai",
                                  mobile: "9856741230",
                                  pincode: "600001",
                                  address: "Anna Nagar, Near Park"
                                },
                                {
                                  state: "Delhi",
                                  district: "New Delhi",
                                  mobile: "9856112233",
                                  pincode: "110001",
                                  address: "Connaught Place, Block A"
                                }
                              ];

                              const addressContainer = document.getElementById("addressContainer");

                              newAddresses.forEach((addr, index) => {
                                const newCard = document.createElement("div");
                                newCard.classList.add("card", "address-card", "p-3");
                                newCard.setAttribute("onclick", "selectAddress(this)");

                                newCard.innerHTML = `
                                      <div class="d-flex justify-content-between">
                                          <h6>Address ${index + 4}</h6>
                                          <i class="fas fa-trash delete-btn" onclick="removeAddress(event, this)"></i>
                                      </div>
                                      <p style="text-align: justify; margin: unset;"><strong>State:</strong> ${addr.state}</p>
                                      <p style="text-align: justify; margin: unset;"><strong>District:</strong> ${addr.district}</p>
                                      <p style="text-align: justify; margin: unset;"><strong>Mobile:</strong> ${addr.mobile}</p>
                                      <p style="text-align: justify; margin: unset;"><strong>Pincode:</strong> ${addr.pincode}</p>
                                      <p style="text-align: justify; margin: unset;"><strong>Address:</strong> ${addr.address}</p>
                                  `;
                                addressContainer.appendChild(newCard);
                              });

                              this.style.display = "none"; // Hide the 'More' button after showing more addresses
                            });
                          </script>
                          <div class="row" style="display:none;" id="new_address">
                            <div class="col-md-12">
                              <b>
                                <p class='mb-1'>Add Delivery Details</p>
                              </b>
                              <hr class="mt-1">
                            </div>
                            <div class="col-md-12 near_section">
                              <?php
                              if (!empty($addresslist)) {  ?>
                                <div class="row mb-3">
                                  <?php foreach ($addresslist as $addres) {  ?>

                                  <?php  }  ?>
                                </div>
                              <?php   }   ?>
                              <div class="row" style="font-size: 0.8rem;">
                                <div class="col-md-3">
                                  <p class='mb-1'>State : <span class="text-danger">*</span></p>
                                  <select class="form-control state" id="state2">
                                    <option value="">-- Select State --</option>
                                    <?php
                                    if (!empty($statelist)) {
                                      foreach ($statelist as $list) {   ?>
                                        <option value="<?php echo $list['id']; ?>"><?php echo $list['name']; ?></option>
                                    <?php }
                                    } ?>
                                  </select>
                                </div>
                                <div class="col-md-3">
                                  <p class='mb-1'>District : <span class="text-danger">*</span></p>
                                  <select class="form-control delivery_district" id="delivery_district2">
                                    <option value="">-- Select District --</option>
                                  </select>
                                </div>
                                <div class="col-md-3">
                                  <p class='mb-1'>Pincode : <span class="text-danger">*</span></p>
                                  <input type="text" maxlength='6' class='form-control pincode' value='' placeholder="Enter Pincode">
                                </div>
                                <div class="col-md-3">
                                  <p class='mb-1'>Contact No : </p>
                                  <input type="text" maxlength='10' minlength="10" class='form-control contact' placeholder="Contact No.">
                                </div>
                                <div class="col-md-12">
                                  <p class='mb-1'>Address : <span class="text-danger">*</span></p>
                                  <textarea class='form-control address' placeholder="Enter Delivery Address"></textarea>
                                </div>
                              </div>

                            </div>
                          </div>

                          <div class="row">
                            <div class="col-md-12">
                              <b>
                                <p class='mb-1'>Add Delivery Details</p>
                              </b>
                              <hr class="mt-1">
                            </div>
                            <div class="col-md-12 near_section">
                              <?php
                              if (!empty($addresslist)) {  ?>
                                <div class="row mb-3">
                                  <?php foreach ($addresslist as $addres) {  ?>

                                  <?php  }  ?>
                                </div>
                              <?php   }   ?>
                              <div class="row" style="font-size: 0.8rem;">
                                <div class="col-md-3">
                                  <p class='mb-1'>Pincode : <span class="text-danger">*</span></p>
                                  <input type="text" maxlength='6' class='form-control' name='delivery_pincode' value='' id='pincode3' placeholder="Enter Pincode">
                                </div>
                                <div class="col-md-3">
                                  <p class='mb-1'>State : <span class="text-danger">*</span></p>
                                  <input type="text" maxlength='6' class='form-control' name='delivery_state' value='' id='delivery_state' placeholder="Enter State">
                                  <!-- <select name="delivery_state" id="state" class="form-control">
                                  <option value="">-- Select State --</option>
                                  <?php
                                  if (!empty($statelist)) {
                                    foreach ($statelist as $list) {   ?>
                                      <option value="<?php echo $list['id']; ?>"><?php echo $list['name']; ?></option>
                                  <?php }
                                  } ?>
                                </select> -->
                                </div>
                                <div class="col-md-3">
                                  <p class='mb-1'>District : <span class="text-danger">*</span></p>
                                  <input type="text" maxlength='6' class='form-control' name='delivery_district' value='' id='delivery_district' placeholder="Enter District">
                                  <!-- <select name="delivery_district" id="delivery_district" class="form-control">
                                  <option value="">-- Select District --</option>
                                </select> -->
                                </div>

                                <div class="col-md-3">
                                  <p class='mb-1'>Contact No : </p>
                                  <input type="text" maxlength='10' minlength="10" class='form-control' id='contact' name='delivery_mobileno' placeholder="Contact No.">
                                </div>
                                <div class="col-md-12">
                                  <p class='mb-1'>Address : <span class="text-danger">*</span></p>
                                  <textarea name="delivery_address" id='address' class='form-control' placeholder="Enter Delivery Address"></textarea>
                                </div>
                              </div>
                            </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          

    <script>
      function monitorLocalStorageChanges() {
        var lastSavedLocation = JSON.parse(localStorage.getItem('userLocation')) || {};

        setInterval(function() {
          var currentSavedLocation = JSON.parse(localStorage.getItem('userLocation')) || {};
          console.log(currentSavedLocation)
          if (currentSavedLocation.pincode) {
            $('#pincode3').val(currentSavedLocation.pincode);
          }
          if (currentSavedLocation.state) {
            $('#delivery_state').val(currentSavedLocation.state);
          }
          if (currentSavedLocation.district) {
            $('#delivery_district').val(currentSavedLocation.district);
          }
          if (currentSavedLocation.address) {
            $('#address').val(currentSavedLocation.address)
          }
          $('#contact').val($('#mobileno').val())
          lastSavedLocation = currentSavedLocation;
        }, 1000);
      }

      $(document).ready(function() {
        monitorLocalStorageChanges();
      });
    </script>






    <script>
      $('.state').change(function() {
        $('#state').val($(this).val());
        $('#state').trigger('change');
      })
      $('.delivery_district').change(function() {
        $('#delivery_district').val($(this).val());
        $('#delivery_district').trigger('change');
      })
      $('.pincode').change(function() {
        $('#pincode2').val($(this).val());
      })
      $('.contact').change(function() {
        $('#contact').val($(this).val());
      })
      $('.address').change(function() {
        $('#address').val($(this).val());
      })

      function selectAddress(card) {
        let cards = document.querySelectorAll(".address-card");

        // Reset form fields
        $('#state').val('');
        $('#state').trigger('change');
        $('#delivery_district').val('');
        $('#delivery_district').trigger('change');
        $('#pincode2').val('');
        $('#contact').val('');
        $('#address').val('');

        // Reset & Show Top Loader (Set initial state)
        $('#top_loader').stop(true, true).css({
          'width': '0%',
          'opacity': '1',
          'display': 'block'
        }).animate({
          width: '1%'
        }, 100); // Start animation to 50%

        if (card !== 'none') {
          // Remove active class from all cards and set new active card
          cards.forEach(c => c.classList.remove("active"));
          card.classList.add("active");

          let index = Array.from(cards).indexOf(card);
          selected_card = index;

          let selectedDetails = {
            mobile: card.querySelector('.card_mobile').value,
            state: card.querySelector('.card_state').value,
            district: card.querySelector('.card_district').value,
            address: card.querySelector('.card_address').value,
            pincode: card.querySelector('.card_pincode').value
          };
          // console.log(selectedDetails);

          // Simulate data loading
          setTimeout(() => {
            $('#state').val(selectedDetails.state).trigger('change');
            $('#delivery_district').val(selectedDetails.district).trigger('change');
            $('#pincode2').val(selectedDetails.pincode);
            $('#contact').val(selectedDetails.mobile);
            $('#address').val(selectedDetails.address);

            // Complete top loader animation
            $('#top_loader').animate({
              width: '100%'
            }, 300, function() {
              // Hide loader after full completion
              $(this).fadeOut(300, function() {
                $(this).css('width', '0%'); // Reset width for next usage
              });
            });

          }, 500); // Simulating a 500ms delay for fetching details
        } else {
          // Deselect all cards
          cards.forEach(c => c.classList.remove("active"));
          selected_card = null;

          // Hide top loader instantly after animation
          $('#top_loader').animate({
            width: '100%'
          }, 200, function() {
            $(this).fadeOut(300, function() {
              $(this).css('width', '0%'); // Reset width after hiding
            });
          });
        }
      }
    </script>
    <script>
      $('#new_address_btn').click(function() {
        if ($('#new_address').css('display') == "none") {
          selectAddress('none');
          $('#new_address').css('display', "block");
          $(this).html('New Address -');
        } else {

          $('#new_address').css('display', "none");
          $(this).html('New Address +');
        }
      })
    </script>
    <div class="col-lg-5" style="margin: 15px 0px;">
      <div class="col-lg-12">
        <!-- <h5>  Delivery Location  </h5> -->
        <h5 style="color: white; line-height: inherit; padding: 0px 20px; background: #eb3e55; color: white;  border-top-left-radius: 8px; border-top-right-radius: 8px;">Your order</h5>
      </div>
      <div class="col-lg-12" style="border: 1px solid #dedcdc;">
        <div class="order-area">
          <h6 style="padding: 10px 34px;"> Product Details </h6>
          <?php
          //  echo "<pre>";
          //  print_r($cartdata);die;
          $total_gst = 0;
          $finalprice = 0;
          $delivery_charge = 0;
          foreach ($cartdata as $key => $cart) {
            $prod_id = $cart['id'];

            if (isset($cart['addon_prods'])) {
              $addonproductjs = $cart['addon_prods'];
            } else {
              $addonproductjs = null;
            }

            if (!empty($addonproductjs) && $addonproductjs != null) {
              $addonproduct = json_decode(json_decode($addonproductjs));
            }
          ?>
            <div class="order-product" style="padding: 10px 30px;">
              <div class="thumb">

                <?php $product_image = json_decode($cart['productdata']['product_image']); ?>
                <img src="<?= base_url($product_image[0]); ?>" alt="img">
              </div>
              <div class="details">
                <!-- <h6> Addon Product </h6> -->
                <ul>
                  <?php
                  // $prod_id = $cart['productdata']['id'];
                  // $alladdonprod =  $this->db->get_where('productaddon',array('prod_id'=>$prod_id))->result_array(); 
                  $totaladdonprice = 0;
                  if (!empty($addonproduct)) {
                    foreach ($addonproduct as $addon) {
                      $addonprod_detail = $this->db->get_where('product', array('id' => $addon))->row_array();
                      if (!empty($addonprod_detail)) {
                  ?>
                        <li>
                          <img src="<?= base_url($addonprod_detail['path']); ?>" style="height: 30px;width: 30px;">
                          <span> <?php echo $addonprod_detail['product_name']; ?> </span>
                          <span> ₹ <?php $totaladdonprice  = $totaladdonprice + $addonprod_detail['price'];
                                    echo $addonprod_detail['price']; ?> </span>
                        </li>
                  <?php  }
                    }
                  }    ?>
                </ul>
                <h6><?= $cart['productdata']['product_name']; ?> </h6>
                <p style="margin: 0px;"> ₹ <?= $cart['productdata']['price']; ?> , QTY <?= $cart['qty']; ?>
                  <i class="fa fa-clock"></i> <?=
                                              $cart['productdata']['preparation_time']; ?> min Prepration , Total = ₹ <?php $tot_prc = $cart['qty'] * $cart['productdata']['price'] + $totaladdonprice * $cart['qty'];
                                                                                                                      echo $tot_prc;  ?>
                </p>
              </div>
              <?php
              $gst = $this->db->get_where('gstrate', array('id' => $cart['productdata']['gst_rate'], 'status' => 1))->row_array();

              $total_gst = floatval($cart['productdata']['price']) * floatval($gst['rate']) * floatval($cart['qty']) + floatval($total_gst);
              if ($delivery_charge < $cart['productdata']['delivery_charge']) {
                $delivery_charge = $cart['productdata']['delivery_charge'];
              }
              ?>
            </div>
            <div class="col-md-12">
              <ul class="accordion-list" style="list-style-type: none;">
                <li>

                  <div class="answer">
                    <p> <?= $cart['productdata']['desp']; ?> </p>
                  </div>
                </li>
              </ul>
            </div>
            <?php
            $tot_prc = $cart['qty'] * $cart['productdata']['price'] + $totaladdonprice * $cart['qty'];
            $finalprice =  $finalprice + $tot_prc;
            ?>
          <?php } ?>
          <input type="hidden" name="order_total" value="<?= $finalprice; ?>">
          <ul class="amount">
            <li>Subtotal<span>₹ <?= $finalprice; ?>.00</span></li>
            <li>GST<span><?php $tax = ceil(floatval($total_gst));
                          echo $tax; ?>.00</span></li>
            <li>Delivery Charge<span>₹<?php
                                      echo $delivery_charge; ?></span></li>
            <?php if (isset($_SESSION['added_offerdata'])) {
              $dis = $_SESSION['added_offerdata'];
              if ($dis['discount_type'] == 1) {
                $tot_dis = ceil($finalprice * $dis['discount'] / 100);
                $finalprice = $finalprice - $tot_dis;
              } else {
                $tot_dis = $dis['discount'];
                $finalprice = $finalprice - $tot_dis;
              }

              $finalprice =  $finalprice + $tax;
            ?>
              <li>Discount <span>₹ <?= $tot_dis . '<span style="font-size:13px;"></span>'; ?></span></li>
            <?php  }  ?>
            <li class="total">Total<span>₹ <?= $finalprice + $tax + $delivery_charge; ?>.00</span></li>
          </ul>
          <div class="peyment-method">
            <h6>Check payments</h6>
            <ul class="card-area">
              <li>
                <div class="form-check">

                  <input class="form-check-input" type="radio" name="payment_method" value="2" checked id="payment_method2">
                  <label class="form-check-label" for="flexRadioDefault1"> &nbsp&nbsp COD (cash on delivery) </label>
                </div>
              </li>
              <!-- <li>
                    <div class="form-check">
                      <input type="hidden" name="tip_amt" value="0">
                      <input class="form-check-input" type="radio" name="payment_method" value="1" id="payment_method1">
                      <label class="form-check-label" for="payment_method"> &nbsp&nbsp Online </label>
                    </div>
                  </li> -->
            </ul>
          </div>
          <button class='btn btn-secondary w-100' id="checkout" data-bs-toggle="offcanvas" href="#checkoutcanva" role="button" aria-controls="offcanvasExample" type='button' style="background: #cf2e2f; color: white !important;">Proceed</button>

          <style>
            .description {
              text-align: center;
              margin: 5px 0px 20px 0px !important;
              font-size: 16px;
            }

            /* Instant Delivery Section */
            .instant-delivery {
              background-color: #f9f9f9;
              padding: 15px;
              border-radius: 8px;
              margin-bottom: 30px;
              text-align: center;
            }

            .instant-delivery h2 {
              color: #e74c3c;
              font-size: 20px;
            }

            .instant-delivery p {
              font-size: 14px;
              margin: 5px 0;
            }

            .instant-button {
              padding: 10px 20px;
              background-color: #e74c3c;
              color: white;
              border: none;
              border-radius: 5px;
              cursor: pointer;
              font-size: 16px;
              transition: background-color 0.3s;
            }

            .instant-button:hover {
              background-color: #c0392b;
            }

            /* Time Slot Selection Section */
            .delivery-time h2 {
              margin-top: 20px;
              font-size: 18px;
              color: #3498db;
            }

            .slots {
              margin-bottom: 20px;
            }

            .slots label {
              display: block;
              font-size: 16px;
              padding: 8px;
              cursor: pointer;
            }

            .slots input[type="radio"] {
              margin-right: 10px;
            }

            /* Submit Button */
            .submit-button {
              display: block;
              width: 100%;
              padding: 12px;
              background-color: #aa1a0d;
              color: white;
              border: none;
              border-radius: 5px;
              cursor: pointer;
              font-size: 18px;
              margin-top: 20px;
              transition: background-color 0.3s;
            }


            .slots label:after {
              content: "" !important;
              position: absolute;
              right: -12px;
              top: 0;
              color: var(--main-color);
            }

            .submit-button:hover {
              background-color: #27ae60;
            }

            /* Styling for Price Breakdown */
            .price-breakdown {
              margin-top: 20px;
              background: #f1f1f1;
              padding: 20px;
              border-radius: 8px;
            }

            .price-item {
              display: flex;
              justify-content: space-between;
              margin: 10px 0;
              font-size: 16px;
            }

            .price-item div {
              font-size: 18px;
              font-weight: bold;
            }

            .total {
              font-size: 20px;
              font-weight: 700;
              color: #e74c3c;
            }

            #deliveryFeeSection {
              color: #e74c3c;
            }

            .instant-button {
              padding: 10px 20px;
              background-color: #e74c3c;
              color: white;
              border: none;
              border-radius: 5px;
              cursor: pointer;
              font-size: 16px;
              transition: background-color 0.3s;
            }

            .instant-button:hover {
              background-color: #c0392b;
            }

            .description {
              text-align: center;
              margin: 5px 0px 20px 0px !important;
              font-size: 16px;
            }
          </style>

          <div class="offcanvas offcanvas-start" tabindex="-1" id="checkoutcanva" aria-labelledby="offcanvasExampleLabel" style="z-index: 100000;">
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="offcanvasExampleLabel">Order Scheduling</h5>
              <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
              <p class="description">Choose your preferred delivery time slot or opt for instant delivery!</p>

              <!-- Instant Delivery Section -->
              <div class="instant-delivery">
                <h2>⚡ Instant Delivery</h2>
                <p>Delivery Time: Within 60-90 minutes</p>
                <p>Delivery Fee: ₹35</p>
                <input type="hidden" name="seduled_time2" id="seduled_time">
                <button type="button" class="instant-button">Select Instant Delivery</button>
              </div>

              <!-- Delivery Slot Selection -->
              <div class="delivery-time">
                <h2>🌞 Morning Delivery</h2>
                <div class="slots">
                  <label>
                    <input type="radio" name="seduled_time" value="8:00 AM - 10:00 AM">
                    8:00 AM - 10:00 AM
                  </label>
                  <label>
                    <input type="radio" name="seduled_time" value="10:00 AM - 12:00 PM">
                    10:00 AM - 12:00 PM
                  </label>
                </div>

                <h2>🌤 Afternoon Delivery</h2>
                <div class="slots">
                  <label>
                    <input type="radio" name="seduled_time" value="12:00 PM - 2:00 PM">
                    12:00 PM - 2:00 PM
                  </label>
                  <label>
                    <input type="radio" name="seduled_time" value="2:00 PM - 4:00 PM">
                    2:00 PM - 4:00 PM
                  </label>
                </div>

                <h2>🌙 Evening Delivery</h2>
                <div class="slots">
                  <label>
                    <input type="radio" name="seduled_time" value="4:00 PM - 6:00 PM">
                    4:00 PM - 6:00 PM
                  </label>
                  <label>
                    <input type="radio" name="seduled_time" value="6:00 PM - 8:00 PM">
                    6:00 PM - 8:00 PM
                  </label>
                </div>
              </div>

              <div class="price-breakdown">
                <div class="price-item">
                  <div>Base Price</div>
                  <div id="basePrice">₹ <?= $finalprice; ?>.00</div>
                </div>
                <div class="price-item">
                  <div>GST</div>
                  <div id="gstPrice">₹ <?= ceil(floatval($total_gst)); ?>.00</div>
                </div>
                <div class="price-item" id="deliveryFeeSection">
                  <div>Delivery Fee</div>
                  <div id="deliveryFee">₹ 0.00</div>
                </div>
                <div class="price-item total">
                  <div>Total</div>
                  <div id="totalPrice">₹ <?= $finalprice + $tax + $delivery_charge; ?>.00</div>
                </div>
              </div>


              <!-- Submit Button -->
              <button class="submit-button">Proceed to Checkout</button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
  </div>
  </form>
  </div>
  </div>

  <div class="mobile-checkout-area">
    <h3 style="padding: 0px 10px; font-size: medium; font-weight: 700;">
      <a href="<?php echo base_url(); ?>"><i class="fas fa-arrow-left"></i></a> &nbsp;&nbsp;
      <i class="fas fa-shopping-cart"></i> Checkout
    </h3>

    <div style="box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px; margin: 10px; border-radius: 5px; padding: 15px 0px;">
      <div style="display: flex; justify-content: space-between; padding: 5px 18px; font-size: 13px; font-weight: bolder;">
        <div>Delivery Address</div>
        <div style="color: #0099ff;">+ Add</div>
      </div>
      <div>
        <p style="font-size: 12px; padding: 0px 40px 0px 40px; line-height: 17px; margin: 0px;"><b>Vivek Kumar (Hotel)</b><br>
          933+PMC Naya Toli Chauk, samlong Ranchi Jharkhand 834001, India<br>
          Flat/Building: St Mangal tower,<br>
          Floor No: 2, <br>
          +91-9876432186 <br>
          <span style="color: #0099ff; font-weight:bolder">Change</span>
        </p>
      </div>
    </div>


    <div style="box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px; margin: 10px; border-radius: 5px; padding: 15px 0px;">
      <div style="display: flex; justify-content: space-between; padding: 5px 18px; font-size: 13px; font-weight: bolder;">
        <div>Select Delivery Option</div>
      </div>
      <div style="font-size: 13px; display: flex; justify-content: space-between; padding: 7px 40px;">
        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
          <input type="radio" name="delivery_option" style="appearance: none; width: 20px; height: 20px; border: 2px solid #ccc; border-radius: 50%; outline: none; transition: 0.3s; cursor: pointer;" onclick="selectDeliveryOption(this, 'Express Deliver')">
          <div style="line-height: 12px;"><b>Express Deliver</b><br> <span style="font-size: 10px;">Instant 90 minute</span></div>
        </label>

        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
          <input type="radio" name="delivery_option" value="Schedule Deliver" style="appearance: none; width: 20px; height: 20px; border: 2px solid #ccc; border-radius: 50%; outline: none; transition: 0.3s; cursor: pointer;" onclick="selectDeliveryOption(this, 'Schedule Deliver')">
          <div style="line-height: 12px;"><b>Schedule Deliver</b><br> <span style="font-size: 10px;">Schedule Your Delivery</span></div>
        </label>
      </div>
    </div>

    <div id="expectedDeliveryDates" style="display: none; box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px; margin: 10px; border-radius: 5px; padding: 15px 0px;">
      <div style="display: flex; justify-content: space-between; padding: 5px 18px; font-size: 13px; font-weight: bolder;">
        <div>Expected Delivery Dates</div>
      </div>
      <div style="font-size: 13px; padding: 0px 17px;">
        <label style="width: 100%;">
          Select a Date
          <input type="date" name="delivery_option" id="delivery_date" style="appearance: none; width: 100%; height: 35px; border: 2px solid #ccc; outline: none; transition: 0.3s; cursor: pointer; padding: 11px 20px; border-radius: 10px; margin: 6px 0px;" min="<?= date('Y-m-d'); ?>" max="<?= date('Y-m-d', strtotime('+1 day')); ?>" value="<?= date('Y-m-d'); ?>" onchange="updateTimeSlots(this.value)">

          <script>
            function updateTimeSlots(selectedDate) {
              const timeSlotsContainer = document.querySelector('.time-slot-label').parentElement;
              timeSlotsContainer.innerHTML = ''; // Clear existing slots

              const currentDate = new Date().toISOString().split('T')[0];
              const isToday = selectedDate === currentDate;
              let startTime = isToday ? Math.max(new Date().getHours() + 1, 9) : 9; // Start from 9 AM or next hour if today

              for (let hour = startTime; hour < 22; hour++) {
                const startSlot = `${hour % 12 || 12} ${hour < 12 ? 'AM' : 'PM'}`;
                const endSlot = `${(hour + 1) % 12 || 12} ${(hour + 1) < 12 ? 'AM' : 'PM'}`;
                const slotValue = `${startSlot} - ${endSlot}`;

                const label = document.createElement('label');
                label.style.cssText = "display: flex; align-items: center; gap: 10px; cursor: pointer; border: 2px solid #ccc; justify-content: center; border-radius: 5px; transition: all 0.3s ease-in-out; font-size: 12px; height: 29px; flex: 1 1 calc(33.33% - 10px); box-sizing: border-box;";
                label.classList.add('time-slot-label');

                const input = document.createElement('input');
                input.type = 'radio';
                input.name = 'time_slot';
                input.value = slotValue;
                input.style.display = 'none';
                input.onclick = () => highlightSelected(input);

                const span = document.createElement('span');
                span.style.fontWeight = 'bold';
                span.textContent = slotValue;

                label.appendChild(input);
                label.appendChild(span);
                timeSlotsContainer.appendChild(label);
              }
            }

            // Initialize slots for the current date
            document.addEventListener('DOMContentLoaded', () => {
              updateTimeSlots(document.getElementById('delivery_date').value);
            });
          </script>
        </label>
      </div>
      <div>
        <span style="font-size: 13px; padding: 0px 17px; font-weight: bolder;">Available Time Slots</span>
        <div style="display: flex; flex-wrap: wrap; gap: 10px; padding: 10px 26px; overflow-x: auto;">
          <?php
          date_default_timezone_set('Asia/Kolkata'); // Set your timezone
          $currentTime = strtotime(date('H:00')); // Current hour rounded down
          $endTime = strtotime('22:00'); // End time for slots

          // Skip the current time slot
          $currentTime = strtotime('+1 hour', $currentTime);

          while ($currentTime < $endTime) {
            $startSlot = date('g A', $currentTime);
            $endSlot = date('g A', strtotime('+1 hour', $currentTime));
            $slotValue = $startSlot . ' - ' . $endSlot;
          ?>
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; border: 2px solid #ccc; padding: 10px 15px; border-radius: 5px; transition: all 0.3s ease-in-out; font-size: 12px; height: 29px; flex: 1 1 calc(33.33% - 10px); box-sizing: border-box;" class="time-slot-label">
              <input type="radio" name="time_slot" value="<?= $slotValue; ?>" style="display: none;" onclick="highlightSelected(this)">
              <span style="font-weight: bold;"><?= $slotValue; ?></span>
            </label>
          <?php
            $currentTime = strtotime('+1 hour', $currentTime);
          }
          ?>
        </div>

        <script>
          function highlightSelected(radio) {
            document.querySelectorAll('.time-slot-label').forEach(label => {
              label.style.borderColor = '#ccc';
              label.style.backgroundColor = 'transparent';
            });
            const parentLabel = radio.closest('.time-slot-label');
            parentLabel.style.borderColor = '#007bff';
            parentLabel.style.backgroundColor = 'rgba(0, 123, 255, 0.1)';
          }

          // Show/Hide Expected Delivery Dates based on "Schedule Deliver" selection
          document.querySelectorAll('input[type="radio"][name="delivery_option"]').forEach(option => {
            option.addEventListener('click', function() {
              const expectedDeliveryDates = document.getElementById('expectedDeliveryDates');
              if (this.value === 'Schedule Deliver') {
                expectedDeliveryDates.style.display = 'block';
              } else {
                expectedDeliveryDates.style.display = 'none';
              }
            });
          });
        </script>
      </div>
    </div>


    <div style="box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px; margin: 10px; border-radius: 5px; padding: 15px 0px;">
      <div style="display: flex; justify-content: space-between; padding: 5px 18px; font-size: 13px; font-weight: bolder;">
        <div>Payment Method</div>
      </div>
      <div style="font-size: 13px; padding: 0px 17px;">
        <label style="width: 100%;">
          Choose Your Payment Type
          <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; border: 2px solid #ccc; padding: 10px 34px; margin-top: 7px;border-radius: 5px; transition: all 0.3s ease-in-out; font-size: 12px; height: 51px;" class="time-slot-label">
            <input type="radio" name="time_slot" value="cod" style="display: none;" onclick="highlightSelected(this)">
            <span style="font-weight: bold; font-size: medium;"><i class="fas fa-rupee-sign"></i> &nbsp;&nbsp; Cash On Delivery</span>
          </label>
        </label>
      </div>
    </div>


    <div style="box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px; margin: 10px; border-radius: 5px; padding: 15px 0px;">
      <div style="display: flex; justify-content: space-between; padding: 5px 18px; font-size: 13px; font-weight: bolder;">
        <div>Bill Summary</div>
      </div>
      <div style="font-size: 13px; padding: 0px 17px;">
        <label style="width: 100%;">
          <div style="margin-bottom: 0px; padding: 6px; background: #80808017; border-radius: 5px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 10px; text-align: left;">
              <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                  <th style="padding: 1px 10px;">Product</th>
                  <th style="padding: 1px 10px;">Qty</th>
                  <th style="padding: 1px 10px;">MRP</th>
                  <th style="padding: 1px 10px;">Price</th>
                  <th style="padding: 1px 10px;">Total</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($cartdata as $cart) : ?>
                  <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 1px 10px;"><?= $cart['productdata']['product_name']; ?><br></td>
                    <td style="padding: 1px 10px; text-align: center;"><?= $cart['qty']; ?></td>
                    <td style="padding: 1px 10px;">₹ <?= $cart['productdata']['price']; ?></td>
                    <td style="padding: 1px 10px;">₹ <?= $cart['productdata']['rate']; ?></td>
                    <td style="padding: 1px 10px;">₹ <?= $cart['qty'] * $cart['productdata']['price']; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div style="margin-top: 20px; font-size: 14px;">
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin: 2px 0px;">
              <span><span style="padding-right:10px"><i class="fas fa-receipt"></i></span><strong> Subtotal</strong></span>
              <span>₹ <?= $finalprice; ?>.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin: 2px 0px;">
              <span><span style="padding-right:3px"><i class="fas fa-truck"></i></span><strong> Delivery Charge</strong></span>
              <span>₹ <?= $delivery_charge; ?>.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin: 2px 0px;">
              <span><span style="padding-right:8px"><i class="fas fa-shopping-bag"></i></span><strong> Handling Charge</strong></span>
              <span>₹ <?= isset($handling_charge) ? $handling_charge : 0; ?>.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: bold; border-top: 1px solid #ddd; padding-top: 10px;">
              <span>Grand Total</span>
              <span>₹ <?= $finalprice + $delivery_charge + (isset($handling_charge) ? $handling_charge : 0); ?>.00</span>
            </div>
          </div>
        </label>
      </div>
    </div>

    <div style="padding: 10px 20px;">
      <button class="btn btn-info" style="width: 100%; background: #ee3f5a; color: white;">Checkout</button>
    </div>
  </div>


  <script>
    function selectDeliveryOption(radio, label) {
      document.querySelectorAll('input[name="delivery_option"]').forEach(input => {
        input.style.backgroundColor = '';
        input.style.borderColor = '#ccc';
      });
      radio.style.backgroundColor = 'rgb(192, 240, 255)';
      radio.style.borderColor = '#007bff';
      console.log(label + ' selected');
    }
  </script>



  <script>
    $(document).ready(function() {
      let basePrice = <?= $finalprice; ?>;
      let gst = <?= ceil(floatval($total_gst)); ?>;
      let deliveryFee = 0;
      let discount = <?= isset($tot_dis) ? $tot_dis : 0; ?>;
      let totalPrice = basePrice + gst + deliveryFee - discount;

      let sedule_button_bg = $('.instant-button').css('background');
      let sedule_button_color = $('.instant-button').css('color');

      function updatePriceDetails() {
        if (deliveryFee > 0) {
          $('#deliveryFeeSection').addClass('instant-delivery-selected');
        } else {
          $('#deliveryFeeSection').removeClass('instant-delivery-selected');
        }
        $('#deliveryFee').text(`₹ ${deliveryFee}.00`);
        totalPrice = basePrice + gst + deliveryFee - discount;
        $('#totalPrice').text(`₹ ${totalPrice}.00`);
      }
      $('.instant-button').click(function() {
        $('#seduled_time').val('instant delivery');
        deliveryFee = 35;
        $('input[name="seduled_time"]').prop('checked', false);
        $(this).css('background', 'none');
        $(this).css('color', 'black');
        $(this).css('border', '1px solid red')
        updatePriceDetails();
      });
      $('input[name="seduled_time"]').change(function() {
        deliveryFee = 0;
        $('.instant-button').css('background', sedule_button_bg);
        $('.instant-button').css('color', sedule_button_color);
        $('.instant-button').css('border', 'none')
        updatePriceDetails();
      });
      updatePriceDetails();
    });
  </script>
  <!-- checkout area end -->
  <script type="text/javascript">
    $(document).ready(function() {



      $('.instant-button').click(function() {
        $('#seduled_time').val('instant delivery');
      })

      $('.accordion-list > li > .answer').hide();
      $('.accordion-list > li').click(function() {
        if ($(this).hasClass("active")) {
          $(this).removeClass("active").find(".answer").slideUp();
        } else {
          $(".accordion-list > li.active .answer").slideUp();
          $(".accordion-list > li.active").removeClass("active");
          $(this).addClass("active").find(".answer").slideDown();
        }
        return false;
      });

      function address_edit(that) {
        var id = $(that).data('id');
        var add = $("#address_" + id).removeClass('seg-disabled');
        $("#address_" + id).removeAttr('readonly');
      }

      $('body').on('change', '#state', function() {
        var stateid = $(this).val();
        $.ajax({
          url: "<?php echo base_url('adminpanel/masterkey/ajax_getdistrict'); ?>",
          method: "POST",
          async: false,
          data: {
            stateid: stateid
          },
          dataType: "json",
          success: function(data) {
            // console.log(data);                  
            $('#delivery_district').html(data);
          }
        });
      });

      $('body').on('change', '#state2', function() {
        var stateid = $(this).val();
        $.ajax({
          url: "<?php echo base_url('adminpanel/masterkey/ajax_getdistrict'); ?>",
          method: "POST",
          async: false,
          data: {
            stateid: stateid
          },
          dataType: "json",
          success: function(data) {
            // console.log(data);                  
            $('#delivery_district2').html(data);
          }
        });
      });

      $('.orderlaterdateselect').hide();
      $('body').on('click', '.selectordertype', function() {
        var selectordertype = $(this).data('id');
        // alert(selectordertype);
        if (selectordertype == 'Order Later') {
          $('.orderlaterdateselect').show();
        } else {
          $('.orderlaterdateselect').hide();
        }

      });


      $('.pickuplaterdateselect').hide();
      $('body').on('click', '.selectpickuptype', function() {
        var selectpickuptype = $(this).data('id');
        // alert(selectpickuptype);
        if (selectpickuptype == 'Pickup Later') {
          $('.pickuplaterdateselect').show();
        } else {
          $('.pickuplaterdateselect').hide();
        }
      });


      $('body').on('click', '.pickup_delivery', function() {
        var pickup_delivery = $(this).data('order');
        $('#clicked_pickup_delivery').val(pickup_delivery);
      });



    });
  </script>

  <script>
    document.getElementById("checkoutForm").addEventListener("submit", function(event) {
      event.preventDefault(); // Prevent default form submission

      var form = this;
      var formData = new FormData(form);

      fetch(form.action, {
          method: "POST",
          body: formData
        })
        .then(response => response.text())
        .then(data => {
          alert("Order placed successfully!");
          window.location.href = "<?php echo base_url('website/index'); ?>"; // Redirect to success page (optional)
        })
        .catch(error => {
          alert("Something went wrong! Please try again.");
          console.error(error);
        });
    });
  </script>