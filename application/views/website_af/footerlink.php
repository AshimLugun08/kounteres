  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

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
<!-- <script src="js/confetti.js"></script>
<script>
    confetti.start();
     if(window.outerWidth < 500){
        confetti.speed = 1;
        confetti.maxCount = 100;
      }
   $(window).on('load',function(){
          $('#exampleModal').modal('show');
      });
</script> -->
