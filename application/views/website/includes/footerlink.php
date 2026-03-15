<script src="https://code.jquery.com/jquery-3.4.1.js" integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU=" crossorigin="anonymous"></script>
<script src="<?php echo base_url('assets/owlcarousel/owl.carousel.min.js'); ?>"></script>


<script src="<?php echo base_url('assets/js/vendor/modernizr-3.6.0.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/vendor/jquery-3.6.0.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/vendor/jquery-migrate-3.3.0.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/slick.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/jquery.syotimer.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/vendor/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/wow.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/slider-range.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/perfect-scrollbar.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/magnific-popup.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/select2.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/waypoints.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/counterup.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/jquery.countdown.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/images-loaded.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/isotope.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/scrollup.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/jquery.vticker-min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/jquery.theia.sticky.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/plugins/jquery.elevatezoom.js'); ?>"></script>
<!-- Template  JS -->
<script src="<?php echo base_url('./assets/js/main.js?v=5.6'); ?>"></script>
<script src="<?php echo base_url('./assets/js/shop.js?v=5.6'); ?>"></script>

<script src="<?php echo base_url('assets/owlcarousel/owl.carousel.min.js'); ?>"></script>
<!-- <script src="https://code.jquery.com/jquery-3.4.1.js" integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU=" crossorigin="anonymous"></script> -->
<script>
    $(document).ready(function() {
        var owl = $('#partenerrr');
        owl.owlCarousel({
            loop: true,
            nav: true,
            margin: 10,
            autoplay: false,
            autoplayTimeout: 1000,
            responsive: {

                0: {

                    items: 1
                },
                375: {

                    items: 1
                },
                600: {

                    items: 2
                },
                960: {

                    items: 3
                },
                1200: {

                    items: 4
                }
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        var owl = $('#choreo');
        owl.owlCarousel({
            loop: true,
            nav: true,
            margin: 10,
            autoplay: false,
            autoplayTimeout: 1000,
            responsive: {

                0: {

                    items: 1
                },
                375: {

                    items: 1
                },
                600: {

                    items: 2
                },
                960: {

                    items: 3
                },
                1200: {

                    items: 4
                }
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        var owl = $('#bands');
        owl.owlCarousel({
            loop: true,
            nav: true,
            margin: 10,
            autoplay: false,
            autoplayTimeout: 1000,
            responsive: {

                0: {

                    items: 1
                },
                375: {

                    items: 1
                },
                600: {

                    items: 2
                },
                960: {

                    items: 3
                },
                1200: {

                    items: 4
                }
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        var owl = $('#event');
        owl.owlCarousel({
            loop: true,
            nav: true,
            margin: 10,
            autoplay: false,
            autoplayTimeout: 1000,
            responsive: {

                0: {

                    items: 1
                },
                375: {

                    items: 1
                },
                600: {

                    items: 2
                },
                960: {

                    items: 3
                },
                1200: {

                    items: 4
                }
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        var owl = $('#venues');
        owl.owlCarousel({
            loop: true,
            nav: true,
            margin: 10,
            autoplay: false,
            autoplayTimeout: 1000,
            responsive: {

                0: {

                    items: 1
                },
                375: {

                    items: 1
                },
                600: {

                    items: 2
                },
                960: {

                    items: 3
                },
                1200: {

                    items: 4
                }
            }
        });
    });
</script>
<!-- share button -->
<script>
    function copyToClipboard() {
        var tempInput = document.createElement("input");
        tempInput.value = window.location.href;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
        alert("Link copied to clipboard!");
    }
</script>
<!-- price changing -->
<script>
document.querySelectorAll('#sizeOptions li a').forEach(function(option) {
    option.addEventListener('click', function(e) {
        e.preventDefault();

        // Remove active class
        document.querySelectorAll('#sizeOptions li').forEach(function(li) {
            li.classList.remove('active');
        });
        this.parentElement.classList.add('active');

        // Get data attributes
        let price = this.getAttribute('data-price');
        let oldPrice = this.getAttribute('data-old');
        let discount = this.getAttribute('data-discount');

        // Update values
        document.getElementById('currentPrice').innerHTML = '<span class="rupee">₹</span>' + price;
        document.getElementById('oldPrice').innerHTML = 'M.R.P.: ₹' + oldPrice;
        document.getElementById('discount').innerHTML = '-' + discount;
    });
});
</script>

<!-- reviews  -->
 <script>
// Replace with your Place ID from Google Maps Platform
const placeId = "YOUR_GOOGLE_PLACE_ID";
const apiKey = "YOUR_GOOGLE_API_KEY";

function fetchGoogleReviews() {
  const url = `https://maps.googleapis.com/maps/api/place/details/json?place_id=${placeId}&fields=reviews&key=${apiKey}`;

  // Fetching requires a backend proxy due to CORS restrictions
  fetch("/proxy?url=" + encodeURIComponent(url))
    .then(res => res.json())
    .then(data => {
      const reviews = data.result.reviews;
      let html = "";

      reviews.forEach(r => {
        html += `
          <div class="review-card">
            <div class="review-avatar">
              <img src="${r.profile_photo_url}" alt="${r.author_name}">
            </div>
            <div class="review-stars">${"★".repeat(r.rating)}${"☆".repeat(5-r.rating)}</div>
            <div class="review-text">"${r.text}"</div>
            <div class="review-author">– ${r.author_name}</div>
          </div>
        `;
      });

      document.getElementById("google-reviews").innerHTML = html;
    })
    .catch(err => console.error(err));
}

fetchGoogleReviews();
</script>

<script>
    // Vendors Carousel
$('#vendor-8-columns').owlCarousel({
    loop: true,
    margin: 20,
    nav: false,
    dots: false,
    responsive: {
        0: { items: 2 },
        600: { items: 3 },
        1000: { items: 5 }
    }
});

// Custom Nav
$('#vendor-8-columns-arrows .prev').click(function() {
    $('#vendor-8-columns').trigger('prev.owl.carousel');
});
$('#vendor-8-columns-arrows .next').click(function() {
    $('#vendor-8-columns').trigger('next.owl.carousel');
});

</script>

<script>
  $(document).ready(function(){
    $(".vendor-carousel").owlCarousel({
      loop:true,
      margin:20,
      nav:true,  // arrows enabled
      dots:false, // disable dots if not needed
      autoplay:true,
      autoplayTimeout:3000,
      autoplayHoverPause:true,
      navText: [
        '<i class="fa fa-chevron-left"></i>',
        '<i class="fa fa-chevron-right"></i>'
      ],
      responsive:{
        0:{ items:1 },
        576:{ items:2 },
        768:{ items:3 },
        992:{ items:4 }
      }
    });
  });
</script>





</body>

</html>