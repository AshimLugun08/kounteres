
<?php
// if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == "com.ecomm.greendotsonline") {

// }else{
    // include 'footer.php' ;
//}?>
<script>
    var mybutton = document.getElementById("myBtn");
    window.onscroll = function() {scrollFunction()};
    function scrollFunction() {
      if (document.body.scrollTop > 10 || document.documentElement.scrollTop > 10) {
        mybutton.style.display = "block";
      } else {
        mybutton.style.display = "none";
      }
    }
// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
</script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script type="text/javascript" src="<?php echo file_url('assets/website/js/slick.js');?>"></script>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
<script type="text/javascript" src="<?php echo file_url('assets/website/js/owl.carousel.min.js');?>"></script>
<script type="text/javascript" src="<?php echo file_url('assets/website/js/custom-slider.js');?>"></script>
<script type="text/javascript" src="<?php echo file_url('assets/website/js/custom.js');?>"></script>
<script type="text/javascript" src="<?php echo file_url('assets/website/js/glider.js');?>"></script>
<script type="text/javascript" src="<?php echo file_url('assets/website/js/main.js');?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.js" ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js" ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/additional-methods.js" ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/additional-methods.min.js" ></script>
<script src="<?php echo file_url('assets/website/js/script.js'); ?>"></script>


 <!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script> -->
 

 <script src="<?php echo base_url('assets/website/js/owl.carousel.min.js');?>"></script>

  <script>
     $(document).ready(function(){
       var owl = $('#partener');
       owl.owlCarousel({
           loop:true,
           prev:true,
           next:true,
           nav:false,
           margin:10,
           autoplay:true,
           autoplayTimeout:1000,
           responsive:{


               0:{


                   items:2
               },
               375:{


                   items:2
               },
               600:{


                   items:3
               },
               960:{


                   items:5
               },
               1200:{


                   items:6
               }
           }
       });
     });
   </script>



<script>
$(document).ready(function(){

  var msg=$('.alert_msg').data('msg');
      var pstatus=$('.alert_msg').data('pstatus');
      if(msg!=''){
        if(pstatus=='success'){
          /* warning ,success,error,info */
          swal({
            title: msg,
            text: ' ',
            icon: 'success',
            timer: 2000,
            buttons: false,
          });

        }else{
          swal({
            title: msg,
            text: ' ',
            icon: 'error',
            timer: 2000,
            buttons: false,
          });

        }

      }
   
      
        var shopid = $('#location_city_once').val();
        $.ajax({
          type:"POST",
          url:"<?php echo base_url("website/ajax_setshop_session"); ?>",
          data:{shopid:shopid},
          success: function(data){
             
           }
        });

    });
 
$('body').on('change','#location_city_once',function(){
        var shopid = $(this).val();
        $.ajax({
          type:"POST",
          url:"<?php echo base_url("website/ajax_setshop_session"); ?>",
          data:{shopid:shopid},
          success: function(data){
              location.reload();             
           }
        });
    });
    setTimeout(function() {
        $('#msgpopup').click();
    },3000); 
</script>
<script>
        // document.querySelector('#shareBtn')
        // .addEventListener('click', event => {
          $(document).ready(function(){
           $('body').on('click','#shareBtn',function(){
         
         var id = $(this).data('id');
        var product_name = $(this).data('product_name');
           
            if (navigator.share) {
                navigator.share({
  
                    // Title that occurs over
                    // web share dialog
                    title: product_name,
  
                    // URL to share
                    url: id
                }).then(() => {
                    console.log('Thanks for sharing!');
                }).catch(err => {
  
                    // Handle errors, if occured
                    console.log(
                    "Error while using Web share API:");
                    console.log(err);
                });
            } else {
  
                // Alerts user if API not available 
                alert("Browser doesn't support this API !");
            }
        });
           });
         </script>
