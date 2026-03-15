<style>
  body {
    font-family: "Roboto Slab", serif;
    font-optical-sizing: auto;
  }

  a {
    color: black;
    text-decoration: none;
  }

  .mobile_header {
    display: none;
  }

  .location_div {
    position: relative;
    top: 100px
  }

  @media(max-width:430px) {
    body {
      background: none !important;
      padding-bottom: 80px;
    }

    #body-overlay {
      display: block;
    }

    .navbar-area {
      display: none;
    }

    .mobile_header {
      display: flex;
      box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
      /* margin-bottom: 10px; */
      justify-content: space-between;
    }

    .container {
      padding: 0px 10px !important;
    }

    .location_div {
      top: 0px;
      padding: 0px 0px !important;
    }

    .cartdetails {
      bottom: 80px;
    }

    .offcanvas {
      top: 104px !important;
    }

    #checkoutcanva{
      top:0px !important;
      z-index: 1000000 !important;
    }

    .current_loc_button {
      bottom: 53px !important;
    }

    .offcanvas-body{
      padding: 16px !important;
    }
  }

  .suggestions-list {
  list-style: none;
  padding: 0;
  margin: 0;
  position: absolute;
  width: 100%;
  background-color: white;
  border: 1px solid #ccc;
  border-top: none;
  z-index: 999;
}

#search_suggestions {
  position: absolute;
  top: 45px;  /* Adjust this value according to your input field */
  left: 0;
  width: 100%;
  max-height: 300px;
  overflow-y: auto;
  background-color: #fff;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
  border: 1px solid #ddd;
  border-radius: 4px;
  padding: 5px 0;
  z-index: 999;
}

.suggestions-list li {
  padding: 10px;
  font-size: 14px;
  color: #333;
  cursor: pointer;
  transition: background-color 0.3s ease, color 0.3s ease;
  border-bottom: 1px solid #f1f1f1;
}

.suggestions-list li:hover {
  background-color: #f5f5f5;
  color: #007bff;
}

.suggestions-list li.active {
  background-color: #007bff;
  color: #fff;
}

.suggestions-list li i {
  margin-right: 10px;
  color: #007bff;
}

/* Additional input field styling */
.search-form {
  position: relative;
}

.search-form .form-group {
  position: relative;
}

.search-form .form-control {
  padding-right: 40px;  /* Space for the search button */
}

</style>

<div class="body-overlay" id="body-overlay"></div>

<div class="td-search-popup" id="td-search-popup">
  <form action="<?= base_url('shop'); ?>" class="search-form">
    <div class="form-group">
      <input type="text" name="search" class="form-control" id="search_product" placeholder="Search.....">
      <!-- Suggestions Dropdown -->
      <ul id="search_suggestions" class="suggestions-list" style="display: none;"></ul>
    </div>
    <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
  </form>
</div>
<!-- //. search Popup -->

 <script>
  $(document).ready(function() {
  // Listen for input in the search box
  $('#search_product').on('input', function() {
    var query = $(this).val().trim();
    if (query.length > 0) {
      $.ajax({
        url: '<?= base_url('website/search_suggestions'); ?>', 
        method: 'GET',
        data: { search: query },
        success: function(response) {
          // console.log(response)
          var res = JSON.parse(response)
          console.log(res)
          var suggestions = res.suggestions;

          $('#search_suggestions').empty();

          if (suggestions.length > 0) {
            $('#search_suggestions').show(); 

            suggestions.forEach(function(suggestion) {
              $('#search_suggestions').append('<li>' + suggestion + '</li>');
            });
          } else {
            $('#search_suggestions').hide();
          }
        },
        error: function() {
          console.error('Error fetching search suggestions');
        }
      });
    } else {
      $('#search_suggestions').hide();
    }
  });

  // Handle user selection of a suggestion
  $('#search_suggestions').on('click', 'li', function() {
    var selectedSuggestion = $(this).text();
    $('#search_product').val(selectedSuggestion); // Set the input value to the selected suggestion
    $('#search_suggestions').hide(); // Hide the suggestions dropdown
  });

  // Optionally, hide the suggestions if the user clicks outside of the input or dropdown
  $(document).on('click', function(event) {
    if (!$(event.target).closest('#td-search-popup').length) {
      $('#search_suggestions').hide();
    }
  });
});

 </script>

<!-- navbar start -->
<header class="navbar-area">
  <nav class="navbar navbar-expand-lg">
    <div class="container nav-container">
      <div class="responsive-mobile-menu">
        <button class="menu toggle-btn d-block d-lg-none" data-target="#themefie_main_menu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="icon-left"></span>
          <span class="icon-right"></span>
        </button>
      </div>
      <div class="logo">
        <a class="main-logo" href="<?= base_url('index'); ?>">
          <img src="<?= base_url('assets/images/logogo.jpg'); ?>" alt="img" style="height: 66px;">
          <!-- <h4>Urban Yummy</h4> -->
        </a>
      </div>
      <div class="collapse navbar-collapse" id="themefie_main_menu">
        <ul class="navbar-nav menu-open">
          <li><a href="<?= base_url('index'); ?>">HOME</a></li>
          <li><a href="<?= base_url('aboutus'); ?>">ABOUT US</a></li>
          <!-- <li><a href="<?= base_url('menu'); ?>">MENU</a></li> -->
          <li><a href="<?= base_url('shop/?dash_cat=8'); ?>">SHOP</a></li>
          <li><a href="<?= base_url('contact'); ?>">CONTACTS</a></li>
          <?php if (isset($_SESSION['userdetails'])) { ?>
            <li>
              <button type="button" class="USERBTN" data-bs-toggle="modal" data-bs-target="#exampleModal">
                USER
              </button>
            </li>
            <!--    <button type="button" class="profile_button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                  <img src="<?= base_url('assets/website/images/08.png'); ?>">
                                </button> -->
          <?php } ?>

          <li>
            <?php if (isset($_SESSION['userdetails'])) { ?>
              <!--<a href="<?= base_url('webuserlogout'); ?>">LOGOUT</a>-->
              <a href="javascript:void(0);" onclick="confirmLogout()">LOGOUT</a>

            <?php } else { ?>
              <a href="<?= base_url('webuserlogin'); ?>">LOGIN</a>
            <?php } ?>
          </li>








          <!-- <li><a href="<?= base_url('website/cart'); ?>">CART  &#128722; </a></li> -->
          <!-- <li class="current-menu-item menu-item-has-children">
                             <a href="#">MORE</a>
                             <ul class="sub-menu ps-0">
                                <li><a href="blog.php">Blog</a></li> 
                                <li><a href="blog-details.php">Blog Details</a></li> 
                                <li><a href="menu-list.php">Menu List</a></li>
                                <li><a href="single-product.php">Shop Details</a></li>
                                <li><a href="cart.php">Cart</a></li>
                                <li><a href="checkout.php">Checkout</a></li>
                             </ul>
                         </li> -->




        </ul>
      </div>
      <!-- <div class="logo">
        <a class="main-logo" href="<?= base_url('index'); ?>">
          <img src="<?= base_url('assets/images/logogo.jpg'); ?>" alt="img"> -->
      <!-- <h4>Urban Yummy</h4> -->
      <!-- </a> -->
      <!-- </div> -->
      <div class="nav-right-part nav-right-part-mobile" style="display: flex; gap:30px;">

        <div class="phone-contact d-md-block d-none">
          <i class="ri-phone-fill float-start"></i>
          +91-8207843569
        </div>
        <div>
          <a class="search" href="#"><i class="fas fa-search"></i></a>
        </div>
        <div>
          <?php if (!empty($_SESSION['userdetails'])) { ?>
            <div style="position: relative;">
              <?php
              $this->db->where('cust_id', $_SESSION['userdetails']['id']);
              $this->db->where('status', 1);
              $count_cart = $this->db->count_all_results('cart');
              //print_r($count_cart); die; 
              ?>
              <a href="<?php echo base_url('/website/Cart'); ?>"><i class="fas fa-shopping-cart"></i></a>
              <span style="background: #e94354; color: white; font-weight: bolder; width: 17px !important; position: absolute; top: -4px; right: -10px; height: 16px; text-align: center; line-height: 17px; border-radius: 50%; font-size: 10px;"><?php echo $count_cart ?></span>
            </div>
          <?php } else { ?>
            <a href="<?php echo base_url('/webuserlogin'); ?>"><i class="fas fa-shopping-cart"></i></a>
          <?php }
          ?>
        </div>
        <!-- <ul>
                        <li> <a class="search" href="#"><i class="ri-search-line"></i></a> </li>
                        <li class="phone-contact d-md-block d-none">
                          <i class="ri-phone-fill float-start"></i>
                            +91-9876543215
                        </li> -->
        <!-- <li class="menu-cart"><a href="cart.php">CART <span>1</span></a></li>
                        <li>49.50 ₹</li> -->
        <!-- </ul> -->
      </div>
      <div class="nav-right-part nav-right-part-desktop" style="display: flex; gap:30px">

        <!-- <div>
                  <i class="ri-phone-fill float-start"></i>
                  +91-9876543215
                  </div> 
                  <div>
                  <a class="search" href="#"><i class="fas fa-search"></i></a>
                  </div>  
                  <div>
                  <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                  </div>               -->
        <!-- <ul> -->
        <!-- <li><a class="search" href="#"><i class="ri-search-line"></i></a> </li>
                        <li class="phone-contact"><i class="ri-phone-fill float-start"></i> +91-9876543215 </li> -->
        <!-- <li class="menu-cart"><a href="cart.php">CART <span>1</span></a></li>
                        <li>49.50 ₹</li> -->
        <!-- </ul> -->
      </div>
    </div>
  </nav>
</header>
<!-- navbar end -->

<?php

if (isset($_SESSION['userdetails'])) {
  $userdata = $_SESSION['userdetails'];
  $userid = $userdata['id'];
  $useraddress = $this->db->get_where('customer_address', array('cust_id' => $userid))->row_array();
  //  print_r($userdata);die;
}

?>
<style>
  @media(max-width:430px) {
    #exampleModal {
      z-index: 100000;
    }
  }
</style>

<?php

// $this->db->select('t1.id,t1.pincode,t1.active_status,t2.name as state_name,t3.name as district_name');
//         $this->db->from('area as t1');
//         $this->db->join('area as t2','t1.state_id=t2.id','left');
//         $this->db->join('area as t3','t1.district_id=t3.id','left');
//         $this->db->group_by('t1.pincode');
//         $this->db->where(array('t1.status' => 1, 't1.active_status' => 1));
//         $qry=$this->db->get();

//         $available_service=$qry->result_array();
$available_service = $this->db->get_where('area', array('status' => 1, 'active_status' => 1))->result_array();
?>
<!-- Modal -->
<!-- Full-Screen Profile Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl custom-modal-width modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content shadow-lg rounded-0 animate-modal">

      <!-- Modal Header -->
      <div class="modal-header text-light d-flex justify-content-center align-items-center" style="background: linear-gradient(135deg, #7f0c0d, #993256); border: none;">
        <h5 class="modal-title fw-bold" id="exampleModalLabel" style="color:white">My Profile</h5>
        <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body text-center" style="background: #f8f9fa; min-height: auto;">

        <!-- Profile Picture -->
        <div class="profile-card mx-auto mt-3">
          <img class="profile-img rounded-circle shadow-lg" src="<?php echo !empty($userdata['img_path']) ? base_url($userdata['img_path']) : base_url('/assets/images/default_image.png'); ?>">
          <h4 class="fw-bold text-dark mt-3"><?= $userdata['name']; ?></h4>
        </div>

        <!-- Profile Details -->
        <div class="container p-3">
          <div class="profile-info">
            <div class="icon-circle"><i class="fa fa-phone"></i></div>
            <p class="mb-0 fw-semibold">+91 <?= $userdata['username']; ?></p>
          </div>

          <div class="profile-info">
            <div class="icon-circle"><i class="fa fa-envelope"></i></div>
            <p class="mb-0 fw-semibold"><?= $userdata['email']; ?></p>
          </div>
        </div>

        <!-- My Orders & Logout -->
        <div class="container p-3">
          <a href="<?= base_url('myallorders'); ?>" class="profile-option">
            <div class="icon-circle"><i class="fas fa-box"></i></div>
            <p class="mb-0 fw-semibold">My Orders</p>
          </a>
          <a href="<?= base_url('website/Cart'); ?>" class="profile-option">
            <div class="icon-circle"><i class="fas fa-shopping-cart"></i></div>
            <p class="mb-0 fw-semibold">Cart</p>
          </a>
          <a href="javascript:void(0);" onclick="confirmLogout()" class="profile-option">
            <div class="icon-circle logout-icon"><i class="fas fa-sign-out-alt"></i></div>
            <p class="mb-0 fw-semibold">Logout</p>
          </a>


        </div>

      </div>

    </div>
  </div>
</div>
<style>
  .modal-bottom .modal-dialog {
    margin: 0;
    bottom: 0;
    position: fixed;
    width: 100%;
    max-width: 100%;
  }

  .modal-bottom .modal-content {
    border-radius: 10px 10px 0 0;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
  }

  .list-group-item {
    cursor: pointer;
  }

  .list-group-item:hover {
    background-color: #f8f9fa;
  }
</style>
<!-- Mobile Header -->
<div style="box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px; position: sticky; top: 0px; z-index: 10000; background: white;">
  <div class="mobile_header" style="padding: 10px 16px 17px 10px;">
    <div>
      <div>
        <a href="<?php echo base_url('/'); ?>" style="background:none; border:none" data-toggle="modal" data-target="#addressModal">
          <img src="<?php echo base_url("assets/images/logogo.jpg"); ?>" style="height: 44px; width: auto; margin: 0px 0px; line-height: 23px; position: relative; top: 1px; left:10px">
          <!-- <i class="fas fa-map-marker-alt" style="color:red"></i> &nbsp;&nbsp; <span style="font-weight: bolder; font-size:20px">Zestybasket...<span> &nbsp;&nbsp; <i class="fas fa-angle-down"></i> -->
        </a>
      </div>
      <!-- <div style="line-height: 7px;"> -->
      <!-- <span style="font-size: smaller;">Ranchi, Jharkhand....</span> -->
      <!-- </div> -->
    </div>
    <div>
      <div>
        <div><button style="font-size: smaller; background: #c14445; border: none; color: white; margin: 10px 0px; border-radius: 5px;"> <i class="fab fa-google-play"></i> Download </button></div>
        <!-- <div style="font-size: smaller; float: inline-end;line-height: 7px;">in 90 min</div> -->
      </div>
    </div>
  </div>
</div>

<div class="container location_div">
  <div style="display: flex; justify-content:space-between; align-items:center; padding: 5px 10px; background: white; margin-bottom:10px;background: #3c6465; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;left: 50%;">
    <div>
      <div>

      </div>
    </div>
    <div>
      <div>
        <div><a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample" style="font-size: small; color:white; cursor:pointer"><i class="fas fa-map-marker-alt"></i> <abbr id="abbr_loc" title="Ranchi, Jharkhand (834010)" style="cursor: pointer;"><span id="location">Turn On Location</span></abbr> <i class="fas fa-angle-down"></i></a></div>
      </div>
    </div>
  </div>

  <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel" style="z-index: 10001; top:133px; border-radius: 10px; background:none;height: max-content;">
    <div class="container offcanvas-header" style="background:white;padding:20px !important; border-top-right-radius: 20px; border-top-left-radius: 20px;">
      <!-- <div class="container" style="display: flex; justify-content:space-between; align-items:center;"> -->
      <h5 class="offcanvas-title" id="offcanvasExampleLabel">Location</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      <!-- </div> -->

    </div>
    <div class="container" style="text-align: center; background:white; padding: 10px;">
          <span id="service_err" style="text-align: center; color:red; font-size:14px"></span>
        </div>
    <div class="container offcanvas-body" style="position:relative; background:white; border-bottom-right-radius: 20px; border-bottom-left-radius: 20px;">
      <div>
       
        <input type="text" class="form-control" id="pincode" placeholder="Enter Pin Code" style="padding-right: 162px;" oninput="getLocationByPincode()">
        <button type="button" class="btn btn-outline-danger current_loc_button" style="position: absolute; right: 15px; top: 18px; font-size: 14px; padding: 6px; height: 34px;"><i class="fas fa-thumbtack"></i> Current Location</button>
      </div>
      <div>
      </div>
      <ul class="list-group loc_list">

      </ul>
    </div>
    <!-- <div>
      <div class="container offcanvas-body" style="background:white; border-bottom-right-radius: 20px; border-bottom-left-radius: 20px;">
        
      </div>
    </div> -->
  </div>

</div>

<!-- <div id="map" style="height: 400px; width: 100%;" style="display: none;"></div> -->

<script>
  // Check if geolocation is available in the browser
  let serviceAvailable = false;
  let act_serv = <?php echo json_encode($available_service); ?>;

  function current_loc() {
    if (navigator.geolocation) {
      // Request the user's current position with high accuracy
      navigator.geolocation.getCurrentPosition(function(position) {
        // Get the latitude and longitude from the geolocation object
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;

        // Create a new LatLng object using the user's current location
        var userLocation = {
          lat: lat,
          lng: lng
        };

        // Use the Geocoding API to get the address from the latitude and longitude
        var geocoder = new google.maps.Geocoder();

        geocoder.geocode({
          'location': userLocation
        }, function(results, status) {
          if (status === 'OK') {
            if (results[0]) {
              console.log("Full Address: " + results[0].formatted_address);

              var pincode = '';
              var state = '';
              var district = '';
              var country = '';
              var addressDetails = {};

              // Extracting components from the geolocation response
              for (var i = 0; i < results[0].address_components.length; i++) {
                var component = results[0].address_components[i];

                if (component.types.includes('postal_code')) {
                  addressDetails['pincode'] = component.long_name;
                }
                addressDetails['address'] = results[0].formatted_address;

                if (component.types.includes('administrative_area_level_1')) {
                  addressDetails['state'] = component.long_name;
                }
                if (component.types.includes('administrative_area_level_3')) {
                  addressDetails['district'] = component.long_name;
                }
                if (component.types.includes('country')) {
                  addressDetails['country'] = component.long_name;
                }
              }

              // Store the location in localStorage
              localStorage.setItem('userLocation', JSON.stringify(addressDetails));

              // Check if the service is available for the given pincode
              for (var i = 0; i < act_serv.length; i++) {
                var pincodeFromActServ = String(act_serv[i].pincode).trim();
                var pincodeFromAddress = String(addressDetails['pincode']).trim();
                if (pincodeFromActServ === pincodeFromAddress) {
                  serviceAvailable = true;
                  break;
                }
              }

              // Display address and availability status
              if (serviceAvailable) {
                var fullAddress = addressDetails['address'];
                var truncatedAddress = fullAddress.length > 20 ? fullAddress.substring(0, 20) + '...' : fullAddress;

                $('#location').html(truncatedAddress);
                $('#abbr_loc').attr('title', fullAddress);
              } else {
                $('#location').html('Service Not Available');
                $('#abbr_loc').attr('title', 'Service Not Available');
              }

            } else {
              console.log("No address found for this location.");
            }
          } else {
            console.error("Geocode failed due to: " + status);
          }
        });

      }, function(error) {
        console.error("Geolocation error:", error);
      }, {
        enableHighAccuracy: true,
        timeout: 5000,
        maximumAge: 0
      });
    } else {
      console.error("Geolocation is not supported by this browser.");
    }
  }

  // Check if there's a saved location in localStorage
  function loadSavedLocation() {
    var savedLocation = localStorage.getItem('userLocation');
    if (savedLocation) {
      var locationDetails = JSON.parse(savedLocation);
      var fullAddress = locationDetails['address'];
      var truncatedAddress = fullAddress.length > 20 ? fullAddress.substring(0, 20) + '...' : fullAddress;

      $('#location').html(truncatedAddress);
      $('#abbr_loc').attr('title', fullAddress);
    }
  }

  // Load the saved location when the page loads
  $(document).ready(function() {
    loadSavedLocation();
  });

  // Call current_loc() to fetch and save location when button is clicked
  $('.current_loc_button').click(function() {
    current_loc();
    $('#offcanvasExample').offcanvas('hide');
  });

  function getLocationByPincode() {
    var pincode = document.getElementById('pincode').value;
    console.log(pincode);

    var geocodeUrl = `https://maps.googleapis.com/maps/api/geocode/json?address=${pincode}&key=AIzaSyCseJAMTmBg5esaCb-VuiRJcoxNPOzWkQ4`;

    fetch(geocodeUrl)
      .then(response => response.json())
      .then(data => {
        if (data.status === "OK") {
          var result = data.results[0];
          var address = result.formatted_address;
          var components = result.address_components;

          var city = '';
          var state = '';
          var country = '';
          var pincode = '';

          components.forEach(function(component) {
            if (component.types.includes('locality')) {
              city = component.long_name;
            }
            if (component.types.includes('administrative_area_level_1')) {
              state = component.long_name;
            }
            if (component.types.includes('country')) {
              country = component.long_name;
            }
            if (component.types.includes('postal_code')) {
              pincode = component.long_name;
            }
          });

          var locationInfo = `
            <li class="list-group-item selected_add">
              <i class="fas fa-map-marker-alt text-danger"></i> ${address}
            </li>
          `;

          $('.loc_list').html(locationInfo);
          serviceAvailable = false;

          $('.selected_add').click(function() {
            for (var i = 0; i < act_serv.length; i++) {
              var pincodeFromActServ = String(act_serv[i].pincode).trim();
              var pincodeFromAddress = String(pincode).trim();
              if (pincodeFromActServ === pincodeFromAddress) {
                serviceAvailable = true;
                break;
              }
            }

            if (serviceAvailable) {
              $('current_loc_button').css('top', '18px');
              $('#service_err').html('');
              var fullAddress = address;
              var truncatedAddress = fullAddress.length > 20 ? fullAddress.substring(0, 20) + '...' : fullAddress;

              $('#location').html(truncatedAddress);
              $('#abbr_loc').attr('title', fullAddress);
              $('.loc_list').html('');
              document.getElementById('pincode').value = '';
              $('#offcanvasExample').offcanvas('hide');

              // Save selected location in localStorage with full details
              var addressDetails = {
                'address': address,
                'pincode': pincode,
                'state': state,
                'district': city,  // Assuming city as district here for demonstration, adjust as needed
                'country': country
              };

              // Save the location in localStorage
              localStorage.setItem('userLocation', JSON.stringify(addressDetails));
            } else {
              $('current_loc_button').css('top', '52px');
              $('#service_err').html('Sorry, we do not serve your area yet');
            }
          });
        }
      })
      .catch(error => {
        console.error("Error fetching data:", error);
      });
  }
</script>







<div class="modal fade" id="location_fetch" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Location</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addressModal" tabindex="-1" role="dialog" aria-labelledby="addressModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-bottom" role="document" style="position: fixed; bottom: 0; margin: 0; width: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addressModalLabel">Select Address</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <ul class="list-group">
          <li class="list-group-item">
            <i class="fas fa-map-marker-alt text-danger"></i> Home, Ranchi, Jharkhand
          </li>
          <li class="list-group-item">
            <i class="fas fa-map-marker-alt text-danger"></i> Office, Hazaribagh, Jharkhand
          </li>
          <li class="list-group-item">
            <i class="fas fa-map-marker-alt text-danger"></i> Friend's House, Bokaro, Jharkhand
          </li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Confirm</button>
      </div>
    </div>
  </div>
</div>


<!-- Custom Styles -->
<style>
  /* Modal Animation */
  .custom-modal-width {
    max-width: 50%;
  }

  @media(max-width:875px) {
    .custom-modal-width {
      max-width: 90%;
    }
  }

  @media(max-width:575px) {
    .custom-modal-width {
      max-width: 100%;
    }
  }

  .animate-modal {
    animation: fadeIn 0.5s ease-in-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Profile Card */
  .profile-card {
    background: white;
    border-radius: 15px;
    padding: 15px;
    display: inline-block;
    box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
    transition: 0.3s;
  }

  .profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 15px 40px rgba(0, 0, 0, 0.2);
  }

  /* Profile Image */
  .profile-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border: 5px solid white;
    transition: 0.3s;
  }

  .profile-img:hover {
    transform: scale(1.05);
  }

  /* Profile Info Boxes */
  .profile-info {
    background: #fff;
    border-radius: 10px;
    padding: 12px;
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    transition: 0.3s;
  }

  .profile-info:hover {
    transform: translateY(-3px);
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
  }

  /* Icon Circles */
  .icon-circle {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #ff4e50, #fc913a);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 18px;
    margin-right: 15px;
    transition: 0.3s;
  }

  .icon-circle:hover {
    transform: scale(1.1);
  }

  /* My Orders & Logout Buttons */
  .profile-option {
    text-decoration: none;
    background: white;
    border-radius: 10px;
    padding: 12px;
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
    transition: 0.3s;
  }

  .profile-option:hover {
    background: #fcf8e3;
    transform: translateY(-3px);
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
  }

  /* Logout Button with Red Glow */
  .logout-icon {
    background: linear-gradient(135deg, #d60000, #ff4747);
    box-shadow: 0px 0px 10px rgba(255, 71, 71, 0.5);
  }

  .logout-icon:hover {
    transform: scale(1.1);
    box-shadow: 0px 0px 15px rgba(255, 71, 71, 0.7);
  }
</style>




<!-- Custom Styles -->




<!---------------------------------- Response Msg ------------------------------------------->
<?php
$popup = "d-none";
$msg = $pstatus = $picon = '';
if ($this->session->flashdata('request_msg') !== NULL) {
  $msg = $this->session->flashdata('request_msg');
  $pstatus = "success";
  $picon = "check";
  $popup = "";
  unset($_SESSION['request_msg']);
}
if ($this->session->flashdata('request_err_msg') !== NULL) {
  $msg = $this->session->flashdata('request_err_msg');
  $pstatus = "danger";
  $picon = "exclamation";
  $popup = "";
  unset($_SESSION['request_err_msg']);
}
?>
<!-- <div class="alert alert-<?php //echo $pstatus 
                              ?> alert-dismissible msg-popup <?php //echo $popup 
                                                              ?>">
          <button type="button" id='msgpopup' class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fa fa-<?php //echo $picon 
                                ?>"></i>
          <?php //echo $msg; 
          ?>
        </div> -->
<div class="alert_msg" data-msg="<?php echo $msg; ?>" data-pstatus="<?php echo $pstatus; ?>"></div>


<!---------------------------------- End Response Msg ------------------------------------------->









<script type="text/javascript">
  $('body').on('change', '#searchyourproducts', function() {
    var search = $('#searchyourproducts').val();
    window.location.href = "<?= base_url('website/shop'); ?>?search=" + search;

  });
</script>


<script>
  function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
      window.location.href = "<?php echo base_url('webuserlogout'); ?>";
    }
  }
</script>


<!-- <script type="text/javascript">
$(document).ready(function(){
    $('body').on('click','#session_cart',function(){
      window.location = "<?php base_url('website/Cart'); ?>";
     });

    $('body').on('click','#database_cart',function(){
      window.location = "<?php base_url('website/Cart'); ?>";
    });

    });

</script> -->