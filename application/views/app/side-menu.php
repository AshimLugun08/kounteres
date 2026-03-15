    <div class="MainMenu" id="MainMenu" role="navigation" style="display: none">
      <button type="button" class="close" aria-label="Close" onClick="$('#MainMenu').hide(); $('body').css('overflow','auto');"><span aria-hidden="true">
          <img src="<?php echo file_url('./assets/app/images/icons/arrow-white.svg'); ?>" class="res_mobile">
        </span>
      </button>
      <?php $loginstatus = $this->Master_model->checkcustomer_login();?>
      <!-- <div class="profileImg">
        <div class="row">
          <?php if($loginstatus == false){?>
            <div class="col-4 pr-1"><img src="<?php echo file_url('/assets/images/blank.png'); ?>" alt="profile"></div>
          <?php }else{ 
            $custdata_123 = $this->db->get_where('customer_detail',array('id'=>$this->session->cuserid,'status'=>'1'))->row_array();
          if(!empty($custdata_123)){?>
            <div class="col-4 pr-1"><img src="<?php echo file_url("$custdata_123[image_path]"); ?>" alt="profile"></div>
          <?php }else{ ?>
            <div class="col-4 pr-1"><img src="<?php echo file_url('/assets/images/blank.png'); ?>" alt="profile"></div>
          <?php }  } ?>
          <div class="col-8 pl-1 pr-1">
            <?php if ($loginstatus == false) { ?>
              <h3>Welcome Guest</h3>
              <div class="LogTracBtn">
                <div class="row">
                  <div class="col-5 pl-1 pr-1"><a href="<?php echo base_url('/app/login'); ?>" class="btn btn-warning">Log In</a></div>
                  <div class="col-7 pl-1 pr-1"><a href="<?php echo base_url('/app/register'); ?>" class="btn btn-warning">Register</a></div>
                </div>
              </div>
            <?php } else { ?>
              <h3>Welcome <br/><?php echo ucfirst($this->session->name); ?></h3>
              <div class="LogTracBtn">
                <div class="row">
                  <div class="col-12 pl-1 pr-1"><a href="<?php echo base_url('./app/logout'); ?>" class="btn btn-warning">Logout</a></div>
                </div>
              </div>
            <?php } ?>
          </div>
          <div class="clearfix"></div>
        </div>
      </div> -->

    </div>