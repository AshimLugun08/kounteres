<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {font-family: "Times New Roman", Georgia, Serif;}
h1, h2, h3, h4, h5, h6 {
  font-family: "Playfair Display";
  letter-spacing: 5px;
}
</style>
<div class="container">
  <div class="row">
    <div class="col-md-12 col-12">
     

<!-- Header -->


<!-- Page content -->
<div class="w3-content" style="max-width:1100px">

  <!-- About Section -->
  <?php if(!empty($blog_list)){
    foreach ($blog_list as $key => $value) {
      $path=(array)json_decode($value['image'],true);  ?>
  <div class="w3-row w3-padding-64" id="about">
    <div class="w3-col m4 w3-padding-large ">
     <img src="<?php echo base_url($path['0']); ?>" class="w3-round w3-image w3-opacity-min" alt="Table Setting" width="600" height="750">
     <p>Date :<?php echo date('Y-F-d h:i:s A', strtotime($value['added_on'])); ?></p>
     <button class="share-button" style="color: darkgreen;" type="button" title="Share this article">
  Share:<i class="fa fa-solid fa-share"></i>
</button>
    </div>

    <div class="w3-col m8 w3-padding-large">
      <h1 class="w3-center"><?php echo $value['title']; ?></h1><br>
      <!-- <h5 class="w3-center">Tradition since 1889</h5> -->
      <p class="w3-large"><?php echo $value['desc']; ?></p>
      
    </div>
  </div>
  <?php   }

  } ?>
    </div>
  </div>
</div>
  
  <hr>

  <script type="text/javascript">
  const shareButton = document.querySelector('.share-button');
const shareDialog = document.querySelector('.share-dialog');
const closeButton = document.querySelector('.close-button');

shareButton.addEventListener('click', event => {
  if (navigator.share) { 
   navigator.share({
      title: 'WebShare API Demo',
      url: '<?= current_url() ?>'
    }).then(() => {
      
    })
    .catch(console.error);
    } else {
        shareDialog.classList.add('is-open');
    }
});

closeButton.addEventListener('click', event => {
  shareDialog.classList.remove('is-open');
});
</script>