   <!--End header-->
   <?php
    // echo PRE;
    // print_r($product);die;
    ?>

   <main class="main">
       <style>
           .container {
               font-family: 'Poppins', sans-serif;

           }

           h1,
           h2,
           h3,
           h4,
           h5,
           h6,
           .font-heading,
           .display-1,
           .display-2,
           .heading-sm-1 {
               font-family: "Poppins", sans-serif;
               font-weight: 600;
           }

           .btn,
           .btn-check:checked+.btn,
           .btn.active,
           .btn.show,
           .btn:first-child:active,
           :not(.btn-check)+.btn:active {
               background-color: #ffffff05;
               color: #000;
               border-color: #ffffff04;
           }

           .detail-info .product-price .current-price {
               font-size: 35px;
               font-family: 'Poppins';
               text-decoration: none;
               font-weight: 500;
           }

           .product-price .current-price .rupee {
               font-size: 16px;
               vertical-align: super;
               margin-right: 2px;
               font-family: 'cursive';
           }

           .detail-info .product-price .old-price {
               text-decoration: line-through;
               color: #B6B6B6;
               font-weight: 400;
               display: block;
               font-size: 15px;
               margin-left: -47px;
               margin-top: 9px;
               font-family: 'cursive', sans-serif;
           }

           .btn:hover,
           .button:hover {
               background-color: #ffffff11;
               color: #444444ff;
           }

           .product-header {
               display: flex;
               justify-content: space-between;
               /* moves wishlist to the right */
               align-items: center;
               /* vertically align items */
           }

           .product-header .wishlist {
               margin-left: auto;
               /* pushes it all the way to the end */
           }
       </style>


       <div class="container mb-30">
           <div class="row">
               <div class="col-xl-11 col-lg-12 m-auto">
                   <div class="row">
                       <div class="col-xl-9">
                           <div class="product-detail accordion-detail">
                               <div class="row mb-50 mt-30">
                                   <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                                       <div class="detail-gallery">
                                           <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                           <!-- MAIN SLIDES -->

                                           <?php
                                            // Build image array dynamically (skip empty images)
                                            $images = [];
                                            if (!empty($product->thumb))     $images[] = $product->thumb;
                                            if (!empty($product->gallery1))  $images[] = $product->gallery1;
                                            if (!empty($product->gallery2))  $images[] = $product->gallery2;
                                            if (!empty($product->gallery3))  $images[] = $product->gallery3;
                                            if (!empty($product->gallery4))  $images[] = $product->gallery4;
                                            if (!empty($product->gallery5))  $images[] = $product->gallery5;
                                            ?>
                                           <div class="product-image-slider">
                                               <?php if (!empty($images)) { ?>
                                                   <?php foreach ($images as $img) { ?>
                                                       <figure class="border-radius-10">
                                                           <img src="<?= file_url($img); ?>" alt="<?= $product->name; ?>" />
                                                       </figure>
                                                   <?php } ?>
                                               <?php } else { ?>
                                                   <!-- Default fallback image -->
                                                   <figure class="border-radius-10">
                                                       <img src="<?= file_url('assets/imgs/no-image.png'); ?>" alt="No image" />
                                                   </figure>
                                               <?php } ?>
                                           </div>
                                           <!-- THUMBNAILS -->
                                           <div class="slider-nav-thumbnails">
                                               <?php if (!empty($images)) { ?>
                                                   <?php foreach ($images as $img) { ?>
                                                       <div>
                                                           <img src="<?= file_url($img); ?>" alt="<?= $product->name; ?> thumbnail" />
                                                       </div>
                                                   <?php } ?>
                                               <?php } ?>
                                           </div>
                                       </div>
                                       <!-- End Gallery -->
                                   </div>
                                   <div class="col-md-6 col-sm-12 col-xs-12">
                                       <div class="detail-info pr-30 pl-30">


                                           <div class="product-header">
                                               <span class="stock-status out-stock">
                                                   <?= $product->b2b_stock == "Out of Stock" ? "Out of Stock" : "Available"; ?>
                                               </span>
                                               <a aria-label="Add To Wishlist" class="action-btn hover-up wishlist" href="<?php echo base_url("website/login"); ?>">
                                                   <i class="fi-rs-heart" style="font-size: 20px;"></i>
                                               </a>
                                               <button class="btn share" type="button" id="shareBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                                   <i class="fa-solid fa-share-from-square" style="font-size: 17px; color: #0061ffba;"></i>
                                               </button>

                                               <div class="dropdown-menu p-3 text-center" aria-labelledby="shareBtn" style="max-width: 280px;">
                                                   <div class="row text-center">

                                                       <!-- Facebook -->
                                                       <div class="col-6 mb-3">
                                                           <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(current_url()); ?>" target="_blank" class="text-decoration-none text-dark">
                                                               <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto" style="width:55px; height:55px;">
                                                                   <i class="fab fa-facebook-f"></i>
                                                               </div>
                                                               <small>Facebook</small>
                                                           </a>
                                                       </div>

                                                       <!-- Twitter -->
                                                       <div class="col-6 mb-3">
                                                           <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(current_url()); ?>" target="_blank" class="text-decoration-none text-dark">
                                                               <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto" style="width:55px; height:55px;">
                                                                   <i class="fab fa-twitter"></i>
                                                               </div>
                                                               <small>Twitter</small>
                                                           </a>
                                                       </div>

                                                       <!-- WhatsApp -->
                                                       <div class="col-6 mb-3">
                                                           <a href="https://wa.me/?text=<?php echo urlencode(current_url()); ?>" target="_blank" class="text-decoration-none text-dark">
                                                               <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto" style="width:55px; height:55px; color:green;">
                                                                   <i class="fab fa-whatsapp"></i>
                                                               </div>
                                                               <small>WhatsApp</small>
                                                           </a>
                                                       </div>

                                                       <!-- Instagram -->
                                                       <div class="col-6 mb-3">
                                                           <a href="#" onclick="copyToClipboard(); return false;" class="text-decoration-none text-dark">
                                                               <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto" style="width:55px; height:55px; color:#C13584;">
                                                                   <i class="fab fa-instagram"></i>
                                                               </div>
                                                               <small>Instagram</small>
                                                           </a>
                                                       </div>

                                                       <!-- Copy Link -->
                                                       <div class="col-6 mb-3">
                                                           <a href="#" onclick="copyToClipboard(); return false;" class="text-decoration-none text-dark">
                                                               <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto" style="width:55px; height:55px;">
                                                                   <i class="fa-solid fa-link"></i>
                                                               </div>
                                                               <small>Copy Link</small>
                                                           </a>
                                                       </div>

                                                       <!-- Email -->
                                                       <div class="col-6 mb-3">
                                                           <a href="mailto:?subject=Check this out&body=<?php echo urlencode(current_url()); ?>" class="text-decoration-none text-dark">
                                                               <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto" style="width:55px; height:55px;">
                                                                   <i class="fa-solid fa-envelope"></i>
                                                               </div>
                                                               <small>Email</small>
                                                           </a>
                                                       </div>

                                                   </div>
                                               </div>
                                           </div>

                                           <!-- <h2 class="title-detail">Invitation Card For All Religion - 2412 -->
                                           <h2 class="title-detail">
                                               <?= $product->name ?>
                                               <!-- <span style="font-size:14px;color:#777;">(SKU: <?= $product->sku ?>)</span> -->

                                               <!-- Share Button -->
                                               <div class="dropdown d-inline-block">
                                                   <div class="info-icon">
                                                       <i class="fa fa-info-circle" aria-hidden="true" style="margin-top: -25px; position: absolute; color: #868686;"></i>
                                                       <div class="info-box">
                                                           <!-- <h4>About This Feature</h4> -->
                                                           <p style="text-align: center;">
                                                               <?= !empty($product->tooltip_name) ? $product->tooltip_name : '' ?>
                                                           </p>
                                                           <!-- For pre-made cards, printing and general design charges will be extra. Customizations such as logos, invitation card add-ons (e.g., Paper Seal/Wax, Vellum Paper, Dori, Normal/Acrylic/EP Stickers, etc.) will incur additiona -->
                                                           </p>
                                                       </div>
                                                   </div>

                                               </div>


                                           </h2>
                                           <div class="product-detail-rating">
                                               <div class="product-rate-cover text-end">
                                                   <div class="product-rate d-inline-block">
                                                       <div class="product-rating" style="width: 90%"></div>
                                                   </div>
                                                   <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                               </div>
                                           </div>
                                           <style>
                                               .product-price-cover {
                                                   font-family: Arial, Helvetica, sans-serif;
                                               }

                                               .product-price {
                                                   display: flex;
                                                   flex-direction: column;
                                                   line-height: 1.3;
                                               }

                                               /* Discount percentage */
                                               .product-price .discount {
                                                   color: #d32f2f;
                                                   font-size: 20px;
                                                   font-weight: 500;
                                                   margin-right: 5px;
                                               }

                                               /* Current price */
                                               .product-price .current-price {
                                                   font-size: 28px;
                                                   font-weight: 600;
                                                   color: #000;
                                               }

                                               .product-price .current-price .rupee {
                                                   font-size: 16px;
                                                   /* smaller rupee sign */
                                                   vertical-align: super;
                                                   /* lift it above */
                                                   margin-right: 2px;
                                               }

                                               /* Old MRP */
                                               .product-price .old-price {
                                                   font-size: 14px;
                                                   color: #777;
                                                   text-decoration: line-through;
                                               }

                                               .info-icon:hover .info-box {
                                                   opacity: 1;
                                                   visibility: visible;
                                                   transform: translateX(-50%) translateY(-5px);
                                                   margin-left: 11px;
                                                   margin-bottom: 28px;
                                               }

                                               /* Quantity pills */
                                               #sizeOptions {
                                                   list-style: none;
                                                   padding: 0;
                                                   margin: 0;
                                                   display: flex;
                                                   gap: 8px;
                                                   flex-wrap: wrap;
                                               }

                                               #sizeOptions li {
                                                   display: inline-block;
                                               }

                                               #sizeOptions li a {
                                                   padding: 0px 12px;
                                                   border: 1px solid #ddd;
                                                   border-radius: 6px;
                                                   display: inline-block;
                                                   color: #333;
                                                   text-decoration: none;
                                                   transition: all .12s ease;
                                                   cursor: pointer;
                                                   background: transparent;
                                               }

                                               /* ACTIVE (red) */
                                               #sizeOptions li.active a {
                                                   color: #fff !important;
                                                   background: #b10000 !important;
                                                   border-color: #b10000 !important;
                                               }
                                           </style>
                                           <?php
                                            $sale     = floatval($product->sale_price);
                                            $cost     = floatval($product->cost_price);
                                            $discount = ($cost > 0) ? round((($cost - $sale) / $cost) * 100) : 0;
                                            ?>
                                           <div class="clearfix product-price-cover">
                                               <div class="product-price">
                                                   <div>
                                                       <span class="discount" id="discount">-<?= $discount ?>%</span>
                                                       <span class="current-price" id="currentPrice">
                                                           <span class="rupee">₹</span><?= $sale ?>
                                                       </span>
                                                   </div>
                                                   <div>
                                                       <span class="old-price" id="oldPrice" style="font-size: 15px; margin-left: -47px;margin-top: 9px;">
                                                           M.R.P.: ₹<?= $cost ?>
                                                       </span>
                                                   </div>
                                               </div>
                                           </div>

                                           <!-- <div class="attr-detail attr-size mb-30">
                                               <strong class="mr-10">Quantity: </strong>
                                               <ul class="list-filter size-filter font-small" id="sizeOptions">
                                                   <li><a href="#" data-price="30" data-old="40" data-discount="25%">50</a></li>
                                                   <li class="active"><a href="#" data-price="38" data-old="52" data-discount="26%">100</a></li>
                                                   <li><a href="#" data-price="50" data-old="65" data-discount="23%">150</a></li>
                                                   <li><a href="#" data-price="70" data-old="90" data-discount="22%">200</a></li>
                                                   <li><a href="#" data-price="100" data-old="120" data-discount="17%">250</a></li>
                                               </ul>
                                           </div> -->


                                           <div class="attr-detail attr-size mb-30">
                                               <strong class="mr-10">Quantity: </strong>

                                               <ul class="list-filter size-filter font-small" id="sizeOptions">
                                                   <?php
                                                    $min  = (int)$product->min_qty;
                                                    $step = (int)$product->qty_mul;
                                                    $mrp  = (float)$product->cost_price;
                                                    $sale = (float)$product->sale_price;

                                                    $count = 5;
                                                    for ($i = 0; $i < $count; $i++) {
                                                        $qty = $min + ($i * $step);
                                                        $price_per_unit = $sale; // modify if you have quantity-based pricing
                                                        $old_price = $mrp;
                                                        $discount = ($old_price > 0) ? round((($old_price - $price_per_unit) / $old_price) * 100) : 0;
                                                        $active = ($i === 0) ? 'active' : '';
                                                    ?>
                                                       <li class="<?= $active ?>">
                                                           <a href="javascript:void(0)" class="qtyItem" data-qty="<?= $qty ?>" data-price="<?= $price_per_unit ?>" data-old="<?= $old_price ?>" data-discount="<?= $discount ?>">
                                                               <?= $qty ?>
                                                           </a>
                                                       </li>
                                                   <?php } ?>
                                               </ul>

                                               <!-- Hidden field to hold selected quantity -->
                                               <input type="hidden" id="selectedQty" value="<?= $min ?>">
                                           </div>

                                           <script>
                                               document.addEventListener('DOMContentLoaded', function() {
                                                   const sizeList = document.getElementById('sizeOptions');
                                                   if (!sizeList) return;

                                                   // helper to update UI fields
                                                   function updatePriceUI(price, oldPrice, discount) {
                                                       const cp = document.getElementById('currentPrice');
                                                       const op = document.getElementById('oldPrice');
                                                       const dp = document.getElementById('discount');

                                                       if (cp) cp.innerHTML = "<span class='rupee'>₹</span>" + price;
                                                       if (op) op.innerHTML = "M.R.P.: ₹" + oldPrice;
                                                       if (dp) dp.innerHTML = "-" + discount + "%";
                                                   }

                                                   // Click handler using event delegation
                                                   sizeList.addEventListener('click', function(e) {
                                                       const a = e.target.closest('a.qtyItem');
                                                       if (!a) return;

                                                       // remove active from all
                                                       sizeList.querySelectorAll('li').forEach(li => li.classList.remove('active'));

                                                       // add active to clicked item's parent <li>
                                                       a.parentElement.classList.add('active');

                                                       // get values
                                                       const qty = a.dataset.qty;
                                                       const price = a.dataset.price;
                                                       const oldPrice = a.dataset.old;
                                                       const discount = a.dataset.discount;

                                                       // set hidden input
                                                       const hidden = document.getElementById('selectedQty');
                                                       if (hidden) hidden.value = qty;

                                                       // update price UI
                                                       updatePriceUI(price, oldPrice, discount);
                                                   });

                                                   // Ensure first item is active and UI synced (in case markup changed)
                                                   (function initDefault() {
                                                       const first = sizeList.querySelector('li a.qtyItem');
                                                       if (!first) return;
                                                       const li = first.closest('li');
                                                       if (li) li.classList.add('active');

                                                       // set hidden and UI
                                                       const qty = first.dataset.qty;
                                                       const price = first.dataset.price;
                                                       const oldPrice = first.dataset.old;
                                                       const discount = first.dataset.discount;
                                                       document.getElementById('selectedQty').value = qty;
                                                       updatePriceUI(price, oldPrice, discount);
                                                   })();
                                               });
                                           </script>



                                           <div class="short-desc mb-30">
                                               <p><?= !empty($product->description) ? $product->description : 'No description available.' ?></p>
                                           </div>
                                           <h4 style="font-family: 'Artigo', sans-serif; font-weight: 500;">Get more, save more! 🎉</h3>
                                               <table class="table table-bordered">
                                                   <thead>
                                                       <tr>
                                                           <th scope="col">Buy quantity</th>
                                                           <th scope="col">Discount</th>
                                                           <th scope="col">Discounted rate</th>
                                                       </tr>
                                                   </thead>
                                                   <tbody>
                                                       <tr>
                                                           <th scope="row">Buy 100 - 150</th>
                                                           <td> Get 25% Off</td>
                                                           <td>Rs. 123.75 each</td>
                                                       </tr>
                                                       <tr>
                                                           <th scope="row">Buy 200 - 450</th>
                                                           <td>Get 30% Off</td>
                                                           <td> Rs. 115.50 each</td>
                                                       </tr>
                                                       <tr>
                                                           <th scope="row">Buy 500+</th>
                                                           <td>Get 35% Off</td>
                                                           <td>Rs. 107.25 each</td>
                                                       </tr>
                                                   </tbody>
                                               </table>
                                               <div class="detail-extralink">
                                                   <!-- <div class="detail-qty border radius">
                                                       <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                                       <input type="text" name="quantity" class="qty-val" value="25" min="25">
                                                       <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                                   </div> -->
                                                   <style>
                                                       .detail-qty .qty-down.disabled,
                                                       .detail-qty .qty-up.disabled {
                                                           opacity: 0.45;
                                                           pointer-events: none;
                                                           cursor: default;
                                                       }

                                                       .no-cursor {
                                                           caret-color: transparent;
                                                           /* hide blinking text cursor */
                                                           pointer-events: none;
                                                           /* prevent clicking inside */
                                                       }

                                                       /* .detail-qty .qty-down,
                                                       .detail-qty .qty-up {
                                                           display: inline-flex;
                                                           align-items: center;
                                                           justify-content: center;
                                                           width: 34px;
                                                           height: 34px;
                                                           border-radius: 6px;
                                                           border: 1px solid #ddd;
                                                           text-decoration: none;
                                                           color: #333;
                                                           background: #fff;
                                                       } */

                                                       /* .detail-qty .qty-val {
                                                           width: 100px;
                                                           text-align: center;
                                                           border: 1px solid #ddd;
                                                           height: 34px;
                                                           margin: 0 6px;
                                                           border-radius: 0px 6px 15px 0px;
                                                           padding: 11px 20px 11px 30px;
                                                       } */
                                                   </style>

                                                   <div class="detail-qty border radius">
                                                       <a href="#" class="qty-down" id="qtyDown"><i class="fi-rs-angle-small-down"></i></a>

                                                       <input type="number" name="quantity" class="qty-val no-cursor" id="qtyInput" value="<?= (int)$product->min_qty ?>" min="<?= (int)$product->min_qty ?>" step="<?= (int)$product->qty_mul ?>">

                                                       <a href="#" class="qty-up" id="qtyUp"><i class="fi-rs-angle-small-up"></i></a>
                                                   </div>

                                                   <script>
                                                       document.addEventListener("DOMContentLoaded", function() {
                                                           const qtyInput = document.getElementById('qtyInput');
                                                           const btnUp = document.getElementById('qtyUp');
                                                           const btnDown = document.getElementById('qtyDown');

                                                           if (!qtyInput || !btnUp || !btnDown) return;

                                                           const minQty = parseInt(qtyInput.getAttribute('min')) || 0;
                                                           const stepQty = Math.max(1, parseInt(qtyInput.getAttribute('step')) || 1);

                                                           // helper to set disabled state on down button
                                                           function refreshButtons() {
                                                               const val = parseInt(qtyInput.value) || minQty;
                                                               if (val <= minQty) {
                                                                   btnDown.classList.add('disabled');
                                                                   btnDown.setAttribute('aria-disabled', 'true');
                                                               } else {
                                                                   btnDown.classList.remove('disabled');
                                                                   btnDown.removeAttribute('aria-disabled');
                                                               }
                                                           }

                                                           // init
                                                           refreshButtons();

                                                           // Up click
                                                           btnUp.addEventListener('click', function(e) {
                                                               e.preventDefault();
                                                               let val = parseInt(qtyInput.value) || minQty;
                                                               val = val + stepQty;
                                                               qtyInput.value = val;
                                                               qtyInput.dispatchEvent(new Event('change', {
                                                                   bubbles: true
                                                               }));
                                                               refreshButtons();
                                                           });

                                                           // Down click
                                                           btnDown.addEventListener('click', function(e) {
                                                               e.preventDefault();
                                                               // if disabled, do nothing (extra safety)
                                                               if (btnDown.classList.contains('disabled')) return;

                                                               let val = parseInt(qtyInput.value) || minQty;
                                                               val = val - stepQty;
                                                               if (val < minQty) val = minQty; // guard
                                                               qtyInput.value = val;
                                                               qtyInput.dispatchEvent(new Event('change', {
                                                                   bubbles: true
                                                               }));
                                                               refreshButtons();
                                                           });

                                                           // Manual change (user types)
                                                           qtyInput.addEventListener('change', function() {
                                                               let val = parseInt(qtyInput.value) || minQty;

                                                               // enforce min and step multiple relative to minQty
                                                               if (val < minQty) val = minQty;

                                                               // Snap to nearest step increment from minQty
                                                               const offset = val - minQty;
                                                               const remainder = offset % stepQty;
                                                               if (remainder !== 0) {
                                                                   // round down to nearest valid step
                                                                   val = val - remainder;
                                                                   if (val < minQty) val = minQty;
                                                               }

                                                               qtyInput.value = val;
                                                               refreshButtons();
                                                           });

                                                           // If you have the quantity tiles (qtyItem) updating the qtyInput elsewhere,
                                                           // after updating qtyInput programmatically call refreshButtons() to sync state.
                                                       });
                                                   </script>




                                                   <div class="product-extra-link2">
                                                       <button type="submit" class="button button-add-to-cart"><i class="fi-rs-shopping-cart"></i>Add to demo</button>
                                                       <!-- <a aria-label="Compare" class="action-btn hover-up" href="<?php echo base_url("website/shopcompare"); ?>"><i class="fi-rs-shuffle"></i></a> -->
                                                   </div>
                                                   <div class="product-extra-link2">
                                                       <button type="submit" class="button button-add-to-cart" style="background-color: #1775e8;"><i class="fi-rs-shopping-cart"></i>Add to cart</button>
                                                       <!-- <a aria-label="Compare" class="action-btn hover-up" href="<?php echo base_url("website/shopcompare"); ?>"><i class="fi-rs-shuffle"></i></a> -->
                                                   </div>
                                                   <style>
                                                       .active-view-badge {
                                                           display: inline-flex;
                                                           align-items: center;
                                                           gap: 6px;
                                                           background: #f2f3f5;
                                                           padding: 6px 12px;
                                                           border-radius: 8px;
                                                           font-size: 14px;
                                                           color: #333;
                                                           font-weight: 500;
                                                       }

                                                       .active-view-badge img {
                                                           width: 22px;
                                                           height: 22px;
                                                       }
                                                   </style>

                                                   <div class="active-view-badge">
                                                       <img src="https://cdn-icons-png.flaticon.com/512/2922/2922510.png" alt="User Icon">
                                                       46 Active View This
                                                   </div>
                                               </div>
                                               <!-- <div class="pincode-check mt-3 mb-20">
                                                   <label for="pincode">Check Demo Order Availability by Pincode</label>
                                                   <div class="input-group" style="max-width:300px;">
                                                       <input type="text" id="pincode" class="form-control" placeholder="Enter your pincode">
                                                       <button class="btn btn-primary" style="background-color: #b10000; color: #fff" onclick="checkPincode()">Check</button>
                                                   </div>
                                                   <small id="pincodeResult" class="form-text mt-2"></small>
                                               </div>


                                               <script>
                                                   function checkPincode() {
                                                       let pincode = document.getElementById("pincode").value;

                                                       fetch("<?= base_url('website/check_pincode') ?>?pincode=" + pincode)
                                                           .then(response => response.json())
                                                           .then(data => {
                                                               let result = document.getElementById("pincodeResult");
                                                               if (data.status === "success") {
                                                                   result.innerHTML = "<span style='color:green;'>" + data.message + "</span>";
                                                               } else if (data.status === "error") {
                                                                   result.innerHTML = "<span style='color:red;'>" + data.message + "</span>";
                                                               } else {
                                                                   result.innerHTML = "<span style='color:orange;'>" + data.message + "</span>";
                                                               }
                                                           });
                                                   }
                                               </script> -->
                                              <!-- <div class="pincode-check mt-3 mb-20">
                                                   <label for="pincode">Check Demo Order Availability by Pincode</label>

                                                   <div class="input-group" style="max-width:300px;">
                                                       <input type="text" id="pincode" class="form-control" placeholder="Enter your pincode">
                                                       <button class="btn btn-primary" style="background-color: #b10000; color: #fff" onclick="checkPincode()">Check</button>
                                                   </div>

                                                   <small id="pincodeResult" class="form-text mt-2"></small>
                                               </div>--application/controllers/adminpanel/Manage.php>

                                               <div class="pincode-check mt-30">
                                                   <label>Check Demo Order Availability by Pincode</label>
                                                   <div class="d-flex">
                                                       <input type="text" id="user_pincode" class="form-control" placeholder="Enter your pincode" style="width: 200px; margin-right: 10px;">
                                                       <button type="button" id="check_pincode_btn" class="btn btn-sm btn-primary">Check</button>
                                                   </div>
                                                   <div id="pincode_result" class="mt-10 font-weight-bold"></div>
                                               </div>

                                               <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                               <script>
                                                   $(document).ready(function() {
                                                       $('#check_pincode_btn').on('click', function() {
                                                           var pincode = $('#user_pincode').val();

                                                           if (pincode == "") {
                                                               $('#pincode_result').html('Please enter a pincode').css('color', 'orange');
                                                               return;
                                                           }

                                                           $.ajax({
                                                               url: "<?= base_url('website/verify_pincode_availability'); ?>",
                                                               method: "POST",
                                                               data: {
                                                                   pincode: pincode
                                                               },
                                                               dataType: "json",
                                                               success: function(response) {
                                                                   if (response.status == "available") {
                                                                       $('#pincode_result').html("✅ Check Demo Order Availability by Pincode").css('color', 'green');
                                                                   } else {
                                                                       $('#pincode_result').html("❌ Not Order Availability by Pincode").css('color', 'red');
                                                                   }
                                                               }
                                                           });
                                                       });
                                                   });
                                               </script>

                                               <script>
                                                   // PHP → JS pincode array
                                                   const availablePincodes = <?= json_encode($pincode); ?>;

                                                   function checkPincode() {
                                                       let input = document.getElementById("pincode").value.trim();
                                                       let result = document.getElementById("pincodeResult");

                                                       if (input === "") {
                                                           result.innerHTML = "<span style='color:red;'>Please enter a pincode.</span>";
                                                           return;
                                                       }

                                                       // Check match
                                                       let match = availablePincodes.find(p => p.pincode == input);

                                                       if (match) {
                                                           result.innerHTML =
                                                               `<span style='color:green;'>
                                                                    ✓ Delivery Available in <b>${match.area}</b>, ${match.city}, ${match.state}
                                                                </span>`;
                                                       } else {
                                                           result.innerHTML =
                                                               "<span style='color:red;'>✗ Sorry, delivery not available for this pincode.</span>";
                                                       }
                                                   }
                                               </script>

                                               <div class="font-xs">
                                                   <ul class="mr-50 float-start">
                                                       <li class="mb-5">Type: <span class="text-brand">Organic</span></li>
                                                       <li class="mb-5">MFG:<span class="text-brand"> Jun 4.2024</span></li>
                                                       <li>LIFE: <span class="text-brand">70 days</span></li>
                                                   </ul>
                                                   <ul class="float-start">
                                                       <li class="mb-5">SKU: <a href="#">FWM15VKT</a></li>
                                                       <li class="mb-5">Tags: <a href="#" rel="tag">Snack</a>, <a href="#" rel="tag">Organic</a>, <a href="#" rel="tag">Brown</a></li>
                                                       <li>Stock:<span class="in-stock text-brand ml-5">8 Items In Stock</span></li>
                                                   </ul>
                                               </div>
                                       </div>
                                       <!-- Detail Info -->
                                   </div>
                               </div>
                               <div class="product-info">
                                   <div class="tab-style3">
                                       <ul class="nav nav-tabs text-uppercase">
                                           <li class="nav-item">
                                               <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description">Description</a>
                                           </li>
                                           <li class="nav-item">
                                               <a class="nav-link" id="Additional-info-tab" data-bs-toggle="tab" href="#Additional-info">Additional info</a>
                                           </li>
                                           <li class="nav-item">
                                               <a class="nav-link" id="Vendor-info-tab" data-bs-toggle="tab" href="#Vendor-info">Vendor</a>
                                           </li>
                                           <li class="nav-item">
                                               <a class="nav-link" id="Reviews-tab" data-bs-toggle="tab" href="#Reviews">Reviews (3)</a>
                                           </li>
                                       </ul>
                                       <div class="tab-content shop_info_tab entry-main-content">
                                           <div class="tab-pane fade show active" id="Description">
                                               <div class="">
                                                   <p>Uninhibited carnally hired played in whimpered dear gorilla koala depending and much yikes off far quetzal goodness and from for grimaced goodness unaccountably and meadowlark near unblushingly crucial scallop tightly neurotic hungrily some and dear furiously this apart.</p>
                                                   <p>Spluttered narrowly yikes left moth in yikes bowed this that grizzly much hello on spoon-fed that alas rethought much decently richly and wow against the frequent fluidly at formidable acceptably flapped besides and much circa far over the bucolically hey precarious goldfinch mastodon goodness gnashed a jellyfish and one however because.</p>
                                                   <ul class="product-more-infor mt-30">
                                                       <li><span>Type Of Packing</span> Bottle</li>
                                                       <li><span>Color</span> Green, Pink, Powder Blue, Purple</li>
                                                       <li><span>Quantity Per Case</span> 100ml</li>
                                                       <li><span>Ethyl Alcohol</span> 70%</li>
                                                       <li><span>Piece In One</span> Carton</li>
                                                   </ul>
                                                   <hr class="wp-block-separator is-style-dots" />
                                                   <p>Laconic overheard dear woodchuck wow this outrageously taut beaver hey hello far meadowlark imitatively egregiously hugged that yikes minimally unanimous pouted flirtatiously as beaver beheld above forward energetic across this jeepers beneficently cockily less a the raucously that magic upheld far so the this where crud then below after jeez enchanting drunkenly more much wow callously irrespective limpet.</p>
                                                   <h4 class="mt-30">Packaging & Delivery</h4>
                                                   <hr class="wp-block-separator is-style-wide" />
                                                   <p>Less lion goodness that euphemistically robin expeditiously bluebird smugly scratched far while thus cackled sheepishly rigid after due one assenting regarding censorious while occasional or this more crane went more as this less much amid overhung anathematic because much held one exuberantly sheep goodness so where rat wry well concomitantly.</p>
                                                   <p>Scallop or far crud plain remarkably far by thus far iguana lewd precociously and and less rattlesnake contrary caustic wow this near alas and next and pled the yikes articulate about as less cackled dalmatian in much less well jeering for the thanks blindly sentimental whimpered less across objectively fanciful grimaced wildly some wow and rose jeepers outgrew lugubrious luridly irrationally attractively dachshund.</p>
                                                   <h4 class="mt-30">Suggested Use</h4>
                                                   <ul class="product-more-infor mt-30">
                                                       <li>Refrigeration not necessary.</li>
                                                       <li>Stir before serving</li>
                                                   </ul>
                                                   <h4 class="mt-30">Other Ingredients</h4>
                                                   <ul class="product-more-infor mt-30">
                                                       <li>Organic raw pecans, organic raw cashews.</li>
                                                       <li>This butter was produced using a LTG (Low Temperature Grinding) process</li>
                                                       <li>Made in machinery that processes tree nuts but does not process peanuts, gluten, dairy or soy</li>
                                                   </ul>
                                                   <h4 class="mt-30">Warnings</h4>
                                                   <ul class="product-more-infor mt-30">
                                                       <li>Oil separation occurs naturally. May contain pieces of shell.</li>
                                                   </ul>
                                               </div>
                                           </div>
                                           <div class="tab-pane fade" id="Additional-info">
                                               <table class="font-md">
                                                   <tbody>
                                                       <tr class="stand-up">
                                                           <th>Stand Up</th>
                                                           <td>
                                                               <p>35″L x 24″W x 37-45″H(front to back wheel)</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="folded-wo-wheels">
                                                           <th>Folded (w/o wheels)</th>
                                                           <td>
                                                               <p>32.5″L x 18.5″W x 16.5″H</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="folded-w-wheels">
                                                           <th>Folded (w/ wheels)</th>
                                                           <td>
                                                               <p>32.5″L x 24″W x 18.5″H</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="door-pass-through">
                                                           <th>Door Pass Through</th>
                                                           <td>
                                                               <p>24</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="frame">
                                                           <th>Frame</th>
                                                           <td>
                                                               <p>Aluminum</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="weight-wo-wheels">
                                                           <th>Weight (w/o wheels)</th>
                                                           <td>
                                                               <p>20 LBS</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="weight-capacity">
                                                           <th>Weight Capacity</th>
                                                           <td>
                                                               <p>60 LBS</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="width">
                                                           <th>Width</th>
                                                           <td>
                                                               <p>24</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="handle-height-ground-to-handle">
                                                           <th>Handle height (ground to handle)</th>
                                                           <td>
                                                               <p>37-45</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="wheels">
                                                           <th>Wheels</th>
                                                           <td>
                                                               <p>12″ air / wide track slick tread</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="seat-back-height">
                                                           <th>Seat back height</th>
                                                           <td>
                                                               <p>21.5″</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="head-room-inside-canopy">
                                                           <th>Head room (inside canopy)</th>
                                                           <td>
                                                               <p>25″</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="pa_color">
                                                           <th>Color</th>
                                                           <td>
                                                               <p>Black, Blue, Red, White</p>
                                                           </td>
                                                       </tr>
                                                       <tr class="pa_size">
                                                           <th>Size</th>
                                                           <td>
                                                               <p>M, S</p>
                                                           </td>
                                                       </tr>
                                                   </tbody>
                                               </table>
                                           </div>
                                           <div class="tab-pane fade" id="Vendor-info">
                                               <div class="vendor-logo d-flex mb-30">
                                                   <img src="<?php echo file_url("assets/imgs/vendor/vendor-18.svg"); ?>" alt="" />
                                                   <div class="vendor-name ml-15">
                                                       <h6>
                                                           <a href="vendor-details-2.html">Noodles Co.</a>
                                                       </h6>
                                                       <div class="product-rate-cover text-end">
                                                           <div class="product-rate d-inline-block">
                                                               <div class="product-rating" style="width: 90%"></div>
                                                           </div>
                                                           <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                                       </div>
                                                   </div>
                                               </div>
                                               <ul class="contact-infor mb-50">
                                                   <li><img src="<?php echo file_url("assets/imgs/theme/icons/icon-location.svg"); ?>" alt="" /><strong>Address: </strong> <span>5171 W Campbell Ave undefined Kent, Utah 53127 United States</span></li>
                                                   <li><img src="<?php echo file_url("assets/imgs/theme/icons/icon-contact.svg"); ?>" alt="" /><strong>Contact Seller:</strong><span>(+91) - 540-025-553</span></li>
                                               </ul>
                                               <div class="d-flex mb-55">
                                                   <div class="mr-30">
                                                       <p class="text-brand font-xs">Rating</p>
                                                       <h4 class="mb-0">92%</h4>
                                                   </div>
                                                   <div class="mr-30">
                                                       <p class="text-brand font-xs">Ship on time</p>
                                                       <h4 class="mb-0">100%</h4>
                                                   </div>
                                                   <div>
                                                       <p class="text-brand font-xs">Chat response</p>
                                                       <h4 class="mb-0">89%</h4>
                                                   </div>
                                               </div>
                                               <p>
                                                   Noodles & Company is an American fast-casual restaurant that offers international and American noodle dishes and pasta in addition to soups and salads. Noodles & Company was founded in 1995 by Aaron Kennedy and is headquartered in Broomfield, Colorado. The company went public in 2013 and recorded a $457 million revenue in 2017.In late 2018, there were 460 Noodles & Company locations across 29 states and Washington, D.C.
                                               </p>
                                           </div>
                                           <div class="tab-pane fade" id="Reviews">
                                               <!--Comments-->
                                               <div class="comments-area">
                                                   <div class="row">
                                                       <div class="col-lg-8">
                                                           <h4 class="mb-30">Customer questions & answers</h4>
                                                           <div class="comment-list">
                                                               <div class="single-comment justify-content-between d-flex mb-30">
                                                                   <div class="user justify-content-between d-flex">
                                                                       <div class="thumb text-center">
                                                                           <img src="<?php echo file_url("assets/imgs/blog/author-2.png"); ?>" alt="" />
                                                                           <a href="#" class="font-heading text-brand">Sienna</a>
                                                                       </div>
                                                                       <div class="desc">
                                                                           <div class="d-flex justify-content-between mb-10">
                                                                               <div class="d-flex align-items-center">
                                                                                   <span class="font-xs text-muted">December 4, 2024 at 3:12 pm </span>
                                                                               </div>
                                                                               <div class="product-rate d-inline-block">
                                                                                   <div class="product-rating" style="width: 100%"></div>
                                                                               </div>
                                                                           </div>
                                                                           <p class="mb-10">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit exercitationem accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos sequi repudiandae minus ab deleniti totam officia id incidunt? <a href="#" class="reply">Reply</a></p>
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                               <div class="single-comment justify-content-between d-flex mb-30 ml-30">
                                                                   <div class="user justify-content-between d-flex">
                                                                       <div class="thumb text-center">
                                                                           <img src="<?php echo file_url("assets/imgs/blog/author-3.png"); ?>" alt="" />
                                                                           <a href="#" class="font-heading text-brand">Brenna</a>
                                                                       </div>
                                                                       <div class="desc">
                                                                           <div class="d-flex justify-content-between mb-10">
                                                                               <div class="d-flex align-items-center">
                                                                                   <span class="font-xs text-muted">December 4, 2024 at 3:12 pm </span>
                                                                               </div>
                                                                               <div class="product-rate d-inline-block">
                                                                                   <div class="product-rating" style="width: 80%"></div>
                                                                               </div>
                                                                           </div>
                                                                           <p class="mb-10">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit exercitationem accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos sequi repudiandae minus ab deleniti totam officia id incidunt? <a href="#" class="reply">Reply</a></p>
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                               <div class="single-comment justify-content-between d-flex">
                                                                   <div class="user justify-content-between d-flex">
                                                                       <div class="thumb text-center">
                                                                           <img src="<?php echo file_url("assets/imgs/blog/author-4.png"); ?>" alt="" />
                                                                           <a href="#" class="font-heading text-brand">Gemma</a>
                                                                       </div>
                                                                       <div class="desc">
                                                                           <div class="d-flex justify-content-between mb-10">
                                                                               <div class="d-flex align-items-center">
                                                                                   <span class="font-xs text-muted">December 4, 2024 at 3:12 pm </span>
                                                                               </div>
                                                                               <div class="product-rate d-inline-block">
                                                                                   <div class="product-rating" style="width: 80%"></div>
                                                                               </div>
                                                                           </div>
                                                                           <p class="mb-10">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit exercitationem accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos sequi repudiandae minus ab deleniti totam officia id incidunt? <a href="#" class="reply">Reply</a></p>
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                       <div class="col-lg-4">
                                                           <h4 class="mb-30">Customer reviews</h4>
                                                           <div class="d-flex mb-30">
                                                               <div class="product-rate d-inline-block mr-15">
                                                                   <div class="product-rating" style="width: 90%"></div>
                                                               </div>
                                                               <h6>4.8 out of 5</h6>
                                                           </div>
                                                           <div class="progress">
                                                               <span>5 star</span>
                                                               <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%</div>
                                                           </div>
                                                           <div class="progress">
                                                               <span>4 star</span>
                                                               <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                                                           </div>
                                                           <div class="progress">
                                                               <span>3 star</span>
                                                               <div class="progress-bar" role="progressbar" style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45%</div>
                                                           </div>
                                                           <div class="progress">
                                                               <span>2 star</span>
                                                               <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">65%</div>
                                                           </div>
                                                           <div class="progress mb-30">
                                                               <span>1 star</span>
                                                               <div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">85%</div>
                                                           </div>
                                                           <a href="#" class="font-xs text-muted">How are ratings calculated?</a>
                                                       </div>
                                                   </div>
                                               </div>
                                               <!--comment form-->
                                               <div class="comment-form">
                                                   <h4 class="mb-15">Add a review</h4>
                                                   <div class="product-rate d-inline-block mb-30"></div>
                                                   <div class="row">
                                                       <div class="col-lg-8 col-md-12">
                                                           <form class="form-contact comment_form" action="#" id="commentForm">
                                                               <div class="row">
                                                                   <div class="col-12">
                                                                       <div class="form-group">
                                                                           <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9" placeholder="Write Comment"></textarea>
                                                                       </div>
                                                                   </div>
                                                                   <div class="col-sm-6">
                                                                       <div class="form-group">
                                                                           <input class="form-control" name="name" id="name" type="text" placeholder="Name" />
                                                                       </div>
                                                                   </div>
                                                                   <div class="col-sm-6">
                                                                       <div class="form-group">
                                                                           <input class="form-control" name="email" id="email" type="email" placeholder="Email" />
                                                                       </div>
                                                                   </div>
                                                                   <div class="col-12">
                                                                       <div class="form-group">
                                                                           <input class="form-control" name="website" id="website" type="text" placeholder="Website" />
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                               <div class="form-group">
                                                                   <button type="submit" class="button button-contactForm">Submit Review</button>
                                                               </div>
                                                           </form>
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                               <div class="row mt-60">
                                   <div class="col-12">
                                       <h2 class="section-title style-1 mb-30">Related products</h2>
                                   </div>
                                   <div class="col-12">
                                       <div class="row related-products">
                                           <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                               <div class="product-cart-wrap hover-up">
                                                   <div class="product-img-action-wrap">
                                                       <div class="product-img product-img-zoom">
                                                           <a href="shop-product-right.html" tabindex="0">
                                                               <img class="default-img" src="<?php echo file_url("assets/imgs/shop/product-2-1.jpg"); ?>" alt="" />
                                                               <img class="hover-img" src="<?php echo file_url("assets/imgs/shop/product-2-2.jpg"); ?>" alt="" />
                                                           </a>
                                                       </div>
                                                       <div class="product-action-1">
                                                           <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-search"></i></a>
                                                           <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="<?php echo base_url("website/login"); ?>" tabindex="0"><i class="fi-rs-heart"></i></a>
                                                           <!-- <a aria-label="Compare" class="action-btn small hover-up" href="<?php echo base_url("website/shopcompare"); ?>" tabindex="0"><i class="fi-rs-shuffle"></i></a> -->
                                                       </div>
                                                       <div class="product-badges product-badges-position product-badges-mrg">
                                                           <span class="hot">Hot</span>
                                                       </div>
                                                   </div>
                                                   <div class="product-content-wrap">
                                                       <h2><a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">Ulstra Bass Headphone</a></h2>
                                                       <div class="rating-result" title="90%">
                                                           <span> </span>
                                                       </div>
                                                       <div class="product-price">
                                                           <span>₹ 238.85 </span>
                                                           <span class="old-price">₹ 245.8</span>
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                           <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                               <div class="product-cart-wrap hover-up">
                                                   <div class="product-img-action-wrap">
                                                       <div class="product-img product-img-zoom">
                                                           <a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">
                                                               <img class="default-img" src="<?php echo file_url("assets/imgs/shop/product-3-1.jpg"); ?>" alt="" />
                                                               <img class="hover-img" src="<?php echo file_url("assets/imgs/shop/product-4-2.jpg"); ?>" alt="" />
                                                           </a>
                                                       </div>
                                                       <div class="product-action-1">
                                                           <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-search"></i></a>
                                                           <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="<?php echo base_url("website/login"); ?>" tabindex="0"><i class="fi-rs-heart"></i></a>
                                                           <!-- <a aria-label="Compare" class="action-btn small hover-up" href="<?php echo base_url("website/shopcompare"); ?>" tabindex="0"><i class="fi-rs-shuffle"></i></a> -->
                                                       </div>
                                                       <div class="product-badges product-badges-position product-badges-mrg">
                                                           <span class="sale">-12%</span>
                                                       </div>
                                                   </div>
                                                   <div class="product-content-wrap">
                                                       <h2><a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">Smart Bluetooth Speaker</a></h2>
                                                       <div class="rating-result" title="90%">
                                                           <span> </span>
                                                       </div>
                                                       <div class="product-price">
                                                           <span>₹ 138.85 </span>
                                                           <span class="old-price">₹ 145.8</span>
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                           <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                               <div class="product-cart-wrap hover-up">
                                                   <div class="product-img-action-wrap">
                                                       <div class="product-img product-img-zoom">
                                                           <a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">
                                                               <img class="default-img" src="<?php echo file_url("assets/imgs/shop/product-4-1.jpg"); ?>" alt="" />
                                                               <img class="hover-img" src="<?php echo file_url("assets/imgs/shop/product-4-2.jpg"); ?>" alt="" />
                                                           </a>
                                                       </div>
                                                       <div class="product-action-1">
                                                           <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-search"></i></a>
                                                           <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="<?php echo base_url("website/login"); ?>" tabindex="0"><i class="fi-rs-heart"></i></a>
                                                           <!-- <a aria-label="Compare" class="action-btn small hover-up" href="<?php echo base_url("website/shopcompare"); ?>" tabindex="0"><i class="fi-rs-shuffle"></i></a> -->
                                                       </div>
                                                       <div class="product-badges product-badges-position product-badges-mrg">
                                                           <span class="new">New</span>
                                                       </div>
                                                   </div>
                                                   <div class="product-content-wrap">
                                                       <h2><a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">HomeSpeak 12UEA Goole</a></h2>
                                                       <div class="rating-result" title="90%">
                                                           <span> </span>
                                                       </div>
                                                       <div class="product-price">
                                                           <span>₹ 738.85 </span>
                                                           <span class="old-price">₹ 1245.8</span>
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                           <div class="col-lg-3 col-md-4 col-12 col-sm-6 d-lg-block d-none">
                                               <div class="product-cart-wrap hover-up mb-0">
                                                   <div class="product-img-action-wrap">
                                                       <div class="product-img product-img-zoom">
                                                           <a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">
                                                               <img class="default-img" src="<?php echo file_url("assets/imgs/shop/product-5-1.jpg"); ?>" alt="" />
                                                               <img class="hover-img" src="<?php echo file_url("assets/imgs/shop/product-3-2.jpg"); ?>" alt="" />
                                                           </a>
                                                       </div>
                                                       <div class="product-action-1">
                                                           <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-search"></i></a>
                                                           <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="<?php echo base_url("website/login"); ?>" tabindex="0"><i class="fi-rs-heart"></i></a>
                                                           <!-- <a aria-label="Compare" class="action-btn small hover-up" href="<?php echo base_url("website/shopcompare"); ?>" tabindex="0"><i class="fi-rs-shuffle"></i></a> -->
                                                       </div>
                                                       <div class="product-badges product-badges-position product-badges-mrg">
                                                           <span class="hot">Hot</span>
                                                       </div>
                                                   </div>
                                                   <div class="product-content-wrap">
                                                       <h2><a href="<?php echo base_url("website/shopproductright"); ?>" tabindex="0">Dadua Camera 4K 2024EF</a></h2>
                                                       <div class="rating-result" title="90%">
                                                           <span> </span>
                                                       </div>
                                                       <div class="product-price">
                                                           <span>₹ 89.8 </span>
                                                           <span class="old-price">₹ 98.8</span>
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <div class="col-xl-3 primary-sidebar sticky-sidebar mt-30">
                           <div class="sidebar-widget widget-category-2 mb-30">
                               <h5 class="section-title style-1 mb-30">Category</h5>
                               <ul>
                                   <li>
                                       <a href="<?php echo base_url("website/shop"); ?>"> <img src="<?php echo file_url("assets/imgs/theme/icons/category-1.svg"); ?>" style="display:none;" alt="" />Venue</a><span class="count">30</span>
                                   </li>
                                   <li>
                                       <a href="<?php echo base_url("website/shop"); ?>"> <img src="<?php echo file_url("assets/imgs/theme/icons/category-2.svg"); ?>" style="display:none;" alt="" />Photographer</a><span class="count">35</span>
                                   </li>
                                   <li>
                                       <a href="<?php echo base_url("website/shop"); ?>"> <img src="<?php echo file_url("assets/imgs/theme/icons/category-3.svg"); ?>" style="display:none;" alt="" />Caterer </a><span class="count">42</span>
                                   </li>
                                   <li>
                                       <a href="<?php echo base_url("website/shop"); ?>"> <img src="<?php echo file_url("assets/imgs/theme/icons/category-4.svg"); ?>" style="display:none;" alt="" />Event Planner</a><span class="count">68</span>
                                   </li>
                                   <li>
                                       <a href="<?php echo base_url("website/shop"); ?>"> <img src="<?php echo file_url("assets/imgs/theme/icons/category-5.svg"); ?>" style="display:none;" alt="" />Band</a><span class="count">87</span>
                                   </li>
                               </ul>
                           </div>
                           <!-- Fillter By Price -->
                           <div class="sidebar-widget price_range range mb-30">
                               <h5 class="section-title style-1 mb-30">Fill by price</h5>
                               <div class="price-filter">
                                   <div class="price-filter-inner">
                                       <div id="slider-range" class="mb-20"></div>
                                       <div class="d-flex justify-content-between">
                                           <div class="caption">From: <strong id="slider-range-value1" class="text-brand"></strong></div>
                                           <div class="caption">To: <strong id="slider-range-value2" class="text-brand"></strong></div>
                                       </div>
                                   </div>
                               </div>
                               <div class="list-group">
                                   <div class="list-group-item mb-10 mt-10">
                                       <label class="fw-600">Cards by Category</label>
                                       <div class="custome-checkbox">
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="" />
                                           <label class="form-check-label" for="exampleCheckbox1"><span>Welcome Board</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox2" value="" />
                                           <label class="form-check-label" for="exampleCheckbox2"><span>Customized Printed petal paper cons</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox3" value="" />
                                           <label class="form-check-label" for="exampleCheckbox3"><span>Badges for Bride & Groom</span></label>

                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="" />
                                           <label class="form-check-label" for="exampleCheckbox11"><span> Return Gift Hamper Tags</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox21" value="" />
                                           <label class="form-check-label" for="exampleCheckbox21"><span>Wedding Itinerary Card / Tent Card</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31"><span>Customized Carry Bag</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="" />
                                           <label class="form-check-label" for="exampleCheckbox11"><span> Fancy Money Envelope</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox21" value="" />
                                           <label class="form-check-label" for="exampleCheckbox21"><span>MGI Envelope</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31"><span>Gaddi Box</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox32" value="" />
                                           <label class="form-check-label" for="exampleCheckbox32"><span>Customized Sticker</span></label>



                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox12" value="" />
                                           <label class="form-check-label" for="exampleCheckbox12"><span>Gift Wrapping Paper & Ribbon</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox22" value="" />
                                           <label class="form-check-label" for="exampleCheckbox22"><span>Add Vallum Paper</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox322" value="" />
                                           <label class="form-check-label" for="exampleCheckbox322"><span>Sweet Boxes Duplex & MDF</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox3122" value="" />
                                           <label class="form-check-label" for="exampleCheckbox3122"><span>Wedding Invitation Cards</span></label>
                                       </div>
                                       <label class="fw-600 mt-15">Cards by Religion</label>
                                       <div class="custome-checkbox">
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox112" value="" />
                                           <label class="form-check-label" for="exampleCheckbox112"><span> Hindu</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox212" value="" />
                                           <label class="form-check-label" for="exampleCheckbox212"><span>Muslim</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Sikh</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Christian</span></label>
                                       </div>
                                       <label class="fw-600 mt-15">Cards by Range</label>
                                       <div class="custome-checkbox">
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox112" value="" />
                                           <label class="form-check-label" for="exampleCheckbox112"><span> Under Rs. 10</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox212" value="" />
                                           <label class="form-check-label" for="exampleCheckbox212"><span>Rs 10 - Rs 25</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 25 - Rs 40</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 40 - Rs 60</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 60 - Rs 85</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 85 - Rs 110</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 110 - Rs 150</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 150 - Rs 250</span></label>

                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 250 - Rs 400</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 400 - Rs 600</span></label>
                                           <br />
                                           <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                           <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 600 - Above</span></label>
                                       </div>
                                   </div>
                               </div>
                               <a href="<?php echo base_url("website/shopgridright"); ?>" class="btn btn-sm btn-default"><i class="fi-rs-filter mr-5"></i> Fillter</a>
                           </div>
                           <!-- Product sidebar Widget -->
                           <div class="sidebar-widget product-sidebar mb-30 p-30 bg-grey border-radius-10">
                               <h5 class="section-title style-1 mb-30">New products</h5>
                               <div class="single-post clearfix">
                                   <div class="image">
                                       <img src="<?php echo file_url("assets/imgs/shop/thumbnail-3.jpg"); ?>" alt="#" />
                                   </div>
                                   <div class="content pt-10">
                                       <h5><a href="<?php echo base_url("website/shop"); ?>">Anniversary card</a></h5>
                                       <p class="price mb-0 mt-5">$99.50</p>
                                       <div class="product-rate">
                                           <div class="product-rating" style="width: 90%"></div>
                                       </div>
                                   </div>
                               </div>
                               <div class="single-post clearfix">
                                   <div class="image">
                                       <img src="<?php echo file_url("assets/imgs/shop/thumbnail-4.jpg"); ?>" alt="#" />
                                   </div>
                                   <div class="content pt-10">
                                       <h6><a href="<?php echo base_url("website/shop"); ?>">Shagun Envelope</a></h6>
                                       <p class="price mb-0 mt-5">$89.50</p>
                                       <div class="product-rate">
                                           <div class="product-rating" style="width: 80%"></div>
                                       </div>
                                   </div>
                               </div>
                               <div class="single-post clearfix">
                                   <div class="image">
                                       <img src="<?php echo file_url("assets/imgs/shop/thumbnail-5.jpg"); ?>" alt="#" />
                                   </div>
                                   <div class="content pt-10">
                                       <h6><a href="<?php echo base_url("website/shop"); ?>">Colorful Wedding card</a></h6>
                                       <p class="price mb-0 mt-5">$25</p>
                                       <div class="product-rate">
                                           <div class="product-rating" style="width: 60%"></div>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           <div class="banner-img wow fadeIn mb-lg-0 animated d-lg-block d-none">
                               <img src="<?php echo file_url("assets/imgs/banner/banner-11.png"); ?>" alt="" />
                               <div class="banner-text">
                                   <span>Oganic</span>
                                   <h4>
                                       Save 17% <br />
                                       on <span class="text-brand">First</span><br />
                                       Buy
                                   </h4>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </main>