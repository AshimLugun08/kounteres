<?php  
include("includes/header.php"); 
  
//repurchase status code

 unset($_SESSION['my_urll']);


 //per pair value
 
 $date=date('Y-m-d');


$total_activation= mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * from user_registration where user_rank_name!='Free User' and activation_date!=''"));

 
$end = date('Y-m-d', strtotime($date. ' - 7 days'));

$first_day_this_month = date('Y-m-01'); 

$last_day_this_month  = date('Y-m-t');

$datesaas=$f['next_repurchase_date'];



 $forOdNextMonth= date('Y-m-d', strtotime("-1 month", strtotime($datesaas)));

  $check_slabas['receive_date']=$forOdNextMonth; 

$end = date('Y-m-d', strtotime($date. ' - 7 days'));

//$check_slabas=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT DISTINCT(`receive_date`) as ss FROM `closing_credit_debit` order by id desc limit 0,1"));

$check_slab=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pv) as totalleftamount from eshop_purchase_detail where user_id='$userid' and pay_status=1"));

$tptal_repurchase11=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pv) as totalleftamount from eshop_purchase_detail where user_id='$userid' and pay_status=1"));

$anual=0;

if ($tptal_repurchase11['totalleftamount']>0) {

    $tptal_repurchase11['totalleftamount']=$tptal_repurchase11['totalleftamount'];

   

}else{

    $tptal_repurchase11['totalleftamount']=0;

  

}

$querys31=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalleftamount from manage_bv_history where income_id='$userid' and position='left' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and purchase_type='0'"));

$repleftamt=$querys31['totalleftamount'];

if ($repleftamt>0) {

   $repleftamt=$repleftamt;

 //  $repleftamtpp=$repleftamt*100;

}else{

   $repleftamt=0; 

  // $leftamtpp=0;

}

$querys32=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalrightamount from manage_bv_history where income_id='$userid' and position='right' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and purchase_type='0'"));

$reprightamt=$querys32['totalrightamount'];

if ($reprightamt>0) {

   $reprightamt=$reprightamt;

 //  $reprightamtpp=$reprightamt*100;

}else{

   $reprightamt=0; 

 //   $rightamtpp=0;

}

$querys1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalleftamount from manage_bv_history where income_id='$userid' and position='left' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution'"));

$leftamt=$querys1['totalleftamount'];
if ($leftamt>0) {
   $leftamt=$leftamt;
}else{
   $leftamt=0; 
}

$querys12=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalrightamount from manage_bv_history where income_id='$userid' and position='right' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution'"));

$rightamt=$querys12['totalrightamount'];

if ($rightamt>0) {
   $rightamt=$rightamt;
}else{
   $rightamt=0; 
}

$querys1g=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalleftamount from manage_bv_history_repurchase where income_id='$userid' and position='left' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty BV Distribution'"));

$leftamtg=$querys1g['totalleftamount'];
if ($leftamtg>0) {
   $leftamtg=$leftamtg;
}else{
   $leftamtg=0; 
}

$querys12g=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalrightamount from manage_bv_history_repurchase where income_id='$userid' and position='right' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty BV Distribution'"));

$rightamtg=$querys12g['totalrightamount'];

if ($rightamtg>0) {
   $rightamtg=$rightamtg;
}else{
   $rightamtg=0; 
}


$querys11=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalleftamount from manage_bv_history where income_id='$userid' and position='left' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and date>='2022-03-29' and date<='2022-05-29'"));
$leftamt_target=$querys11['totalleftamount'];

if ($leftamt1>0) {

   $leftamt1=$leftamt1;

}else{

   $leftamt1=0; 

}

$querys122=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalrightamount from manage_bv_history where income_id='$userid' and position='right' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and date>='2022-03-29' and date<='2022-05-29'"));
$rightamt_target=$querys122['totalrightamount'];

if ($rightamt2>0) {

   $rightamt2=$rightamt2;

}else{

   $rightamt2=0; 

}


$leftamt_rannkk=$leftamt/1000;
$rytamt_rannkk=$rightamt/1000;


$querys1_rank=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalleftamount from manage_bv_history where income_id='$userid' and position='left' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and description!='Carry Forword PV Edit By Admin'"));

$leftamt_rank=$querys1_rank['totalleftamount'];

if ($leftamt_rank>0) {

   $leftamtpv=$leftamt_rank;

}else{

   $leftamtpv=0; 

}

$querys12_rank=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalrightamount from manage_bv_history where income_id='$userid' and position='right' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and description!='Carry Forword PV Edit By Admin'"));

$rightamt_rank=$querys12_rank['totalrightamount'];

if ($rightamt_rank>0) {

   $rightamtpv=$rightamt_rank;

}else{

   $rightamtpv=0; 

}


$uid=$userid;

$strong_leg=0;

$weaker_leg=0;

  if($leftamtpv <= $rightamtpv){

    $strong_leg  = $rightamtpv;

    $weaker_leg  = $leftamtpv;

  }else{

    $strong_leg  = $leftamtpv;

    $weaker_leg  = $rightamtpv;

  }


?>

<!DOCTYPE html>

<html>

    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

        

        <?php include("includes/tittle.php");?>

        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />

        <meta content="Coderthemes" name="author" />

        <meta http-equiv="X-UA-Compatible" content="IE=edge" />


        <!-- C3 charts css -->

        <link href="css/c3.min.css" rel="stylesheet" type="text/css"  />



        <!-- App css -->

        <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />

        <link href="css/core.css" rel="stylesheet" type="text/css" />

        <link href="css/components.css" rel="stylesheet" type="text/css" />

        <link href="css/icons.css" rel="stylesheet" type="text/css" />

        <link href="css/pages.css" rel="stylesheet" type="text/css" />

        <link href="css/menu.css" rel="stylesheet" type="text/css" />

        <link href="css/responsive.css" rel="stylesheet" type="text/css" />

        <script src="https://code.jquery.com/jquery-3.4.1.js"></script>



      <!--   <script src="js/modernizr.min.js"></script> -->

    <style type="text/css">
    
   /* .first-model {
    display: block;
    overflow-x: hidden;
    overflow-y: auto;
    }*/
    
  /*  .second-model {
    display: block;
    overflow-x: hidden;
    overflow-y: auto;
    }*/


   .card-box {
    border-top: none;
    box-shadow: 0 0 30px 0 rgb(0 0 0 / 10%);
    border-radius: 10px;
    height: 140px;
}
    .card-box .font-secondary {
        color: #182141;
    }
    .card-box h4,
    .card-box h2{
        color: #e87600;
    }
    .card-box h2 span,
    .card-box h4 span{
        font-size: 16px;
    }
    .card-box i{
            border-radius: 50%!important;
    }
	.widget-box-two .widget-two-icon{
		color:#fff;
	}
	.corl1{
		background:#23a9de;
	}
	.corl2{
		background:#15313f;
	}
	.corl3{
		background:#d3850b;
	}
	.corl4{
		background:#6c5001;
	}
	.corl5{
		background:#049a85;
	}
	.corl6{
		background:#9e06a1;
	}
	.corl7{
		background:#949700;
	}
	.corl8{
		background:#c54609;
	}
	.corl9{
		background:#484848;
	}
	.corl10{
		background:#5faf03;
	}
	.corl11{
		background:#e37512;
	}
	.corl12{
		background:#430358;
	}
	.corl13{
		background:#222fc7;
	}
	.corl14{
		background:#6c0101;
	}
	.corl16{
	    background:#b34d81;
	}
	.card-box .font-secondary{
		color:#fff;
	}
	.card-box h4, .card-box h2{
		color:#fff;
	}
	.header-title{
		color:#333;
	}
    #example2 {

             border: 2px solid gray;

             padding: 15px 10px;

             box-shadow: 1px 1px 3px 2px #888888;

       background:#fff;

        }

    .mxb{

      margin-right:30px; 

      font-weight:700; 

      color:#000;

      float:left;

    }

    .mxb.last{

      margin-right:0;

    }
    
    .modal-open .modal {
    overflow-x: hidden;
    overflow-y: auto;
}

    </style>

    

    </head>





    <body>



        <!-- Begin page -->

        <div id="wrapper">



            <!-- Top Bar Start -->

              <?php  include("includes/topbar.php"); ?>



            <!-- Top Bar End -->





            <!-- ========== Left Sidebar Start ========== -->

           <?php  include("includes/sidebar.php"); ?>

            <!-- Left Sidebar End -->

<?php 
 
$countr=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * from promo order by n_id desc limit 1"));

$derfg=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select * from promo order by n_id desc limit 1")); 

    if($countr>0){

?>

    <script type="text/javascript">

        $(document).ready(function(){

            //$('#myModal33').modal('show');

        });

    </script>

<?php } ?>

            <!-- Modal -->

<div class="modal fade" id="myModal33" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel">Kullu manali Bonanza</h4>

      </div>

      <div class="modal-body">

        <p><?php echo $derfg['description'];?></p>
        <img src="images/Kullu_manali.jpeg" alt="Kullu Manali Image" style=" width: 555px; ">

      </div>

      <div class="modal-footer">

        <button type="button" class="btn btn-primary" style="margin-bottom:0;" data-dismiss="modal">Close</button>

      </div>

    </div>

  </div>

</div>

 <?php if($f['rank']<6){?>
    <!--<script type="text/javascript">
    
            $(document).ready(function(){
    
                $('#popupmodal2').modal('show');
    
            });
    </script>-->
<?php } ?>

<div class="modal fade" id="popupmodal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel">MONSOON DHAMAKA</h4>

      </div>

      <div class="modal-body">

         <img src="../frontAssets/assets/img/about/IMG-20220709-WA0014.jpg" alt="" style="width:100%; border-radius: 10px;">

      </div>

      <div class="modal-footer">

        <button type="button" class="btn btn-primary" style="margin-bottom:0;" data-dismiss="modal">Close</button>

      </div>

    </div>

  </div>

</div>





            <!-- ============================================================== -->

            <!-- Start right Content here -->

            <!-- ============================================================== -->

            <div class="content-page">

                <!-- Start content -->

                <div class="content">

                    <div class="container">

                           <div class="row">

              <div class="col-xs-12">

                <div class="page-title-box">

                                    <div class="row">
<h4 class="page-title"> Dashboard </h4><br> 
                                        <div class="col-md-6 col-sm-6">

                                           <!--  <h4 class="page-title">Dashboard ( Username : <?php echo $f['username'];?>, User Id : <?php echo $f['user_id'];?>, Name : <?php echo $f['full_name'];?>)</h4><br> -->
                                            <?php
                                             $monthlyts=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pp) as total5 from amount_detail where user_id='".$_SESSION['userpanel_user_id']."'"));
                                             $totalpurchasepv =$monthlyts['total5'];
                                            
                                            ?>


                                        </div>

                                    
                                    </div>

                                    <div class="clearfix"></div>

                                </div>

              </div>

            </div>

    

      <br>

                        <!-- end row -->

      

<?php 



$previous_weeks1 = strtotime("-1 week +1 day");



$start_weeks1 = strtotime("last sunday midnight",$previous_weeks1);

$end_weeks1 = strtotime("next saturday",$start_weeks1);



$start_weeks1 = date("Y-m-d",$start_weeks1);

$end_weeks1 = date("Y-m-d",$end_weeks1);





$d = strtotime("today");

$start_week = strtotime("last sunday midnight",$d);

$end_week = strtotime("next saturday",$d);

$start = date("Y-m-d",$start_week); //First Day of Week

$end = date("Y-m-d",$end_week);  // Last day of week

$last_date = date('Y-m-d', strtotime('-1 Day')); // Last day date


// Code for display last day income //

$yesterday_earning=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total2 from credit_debit where user_id='$userid' and ttype!='Fund Transfer' and (ttype='Retail Incentive' || ttype='Binary Income' || ttype='Gold Binary Income' || ttype='Team Help Bonus' || ttype='Promotional Income' || ttype='Profit Share Income' || ttype='Turnover Income' || ttype='Compound Wallet Income') and receive_date between '$start_weeks1' and '$end_weeks1'"));


// Code for display this week income //

$week_earning=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total3 from credit_debit where user_id='$userid' and ttype!='Fund Transfer' and (ttype='Retail Incentive' || ttype='Binary Income' || ttype='Gold Binary Income' || ttype='Team Help Bonus' || ttype='Promotional Income' || ttype='Profit Share Income' || ttype='Turnover Income' || ttype='Compound Wallet Income') and receive_date between '$start' and '$end'"));


// Code for display total Binary income //

$binary_earning=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Binary Income'"));
$binary_earning_gold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Gold Binary Income'"));

// Code for display total Matching income //

$matching_earning=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total6 from credit_debit where user_id='$userid' and ttype='Reward Bonus'"));



// Code for display total downline member //

$total_downline=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * from matrix_downline where income_id='$userid'"));



// $total_referral=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select id from user_registration where ref_id='$userid' and user_rank_name!='Free User'"));



// $total_referral1=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select id from user_registration where ref_id='$userid' and user_rank_name='Free User'"));



$total_referral=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select id from user_registration where ref_id='$userid' and first_buy_status=1"));



$total_referral1=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select id from user_registration where ref_id='$userid' and first_buy_status=0"));



// Code for display total left downline member //

$total_left_downline=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * from matrix_downline where income_id='$userid' and group_type='1'"));

// Code for display total right downline member //

$total_right_downline=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * from matrix_downline where income_id='$userid' and group_type='2'"));

$total_old_income=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select amount from total_income where user_id='$userid'"));
$oldincome=$total_old_income['amount'];


$totall_earning=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and (ttype='Binary Income' || ttype='Gold Binary Income' || ttype='Self Income' || ttype='Sponsor Income' || ttype='Rank Income' || ttype='Level Income')"));
$allincome=$totall_earning['total66']+$totall_earning['ad_charge']+$totall_earning['tds_charge']+$oldincome;

$today_date=date('Y-m-d', strtotime('-1 day'));
$today_earning=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where receive_date='$today_date' and  user_id='$userid' and (ttype='Binary Income' || ttype='Gold Binary Income' )"));
$todayincome2=$today_earning['total66']+$today_earning['ad_charge']+$today_earning['tds_charge'];

$today_date1=date('Y-m-d');
$today_earning1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where receive_date='$today_date1' and  user_id='$userid' and ( ttype='Binary Income' || ttype='Gold Binary Income' || ttype='Self Income' || ttype='Sponsor Income' || ttype='Rank Income' || ttype='Level Income')"));
$todayincome3=$today_earning1['total66']+$today_earning1['ad_charge']+$today_earning1['tds_charge'];
$todayincome=$todayincome2+$todayincome3;

$self_income=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Self Income'"));

$sponsor_income=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Sponsor Income'"));

$super_sponsor_income=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Special Sponsor Income'"));


$level_income=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Level Income'"));

$rank_income=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total5,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and ttype='Rank Income'"));


// $tot_lcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history where income_id='$userid' and position='left' and description='Carry Forward BV' and status='0'"));
// $tot_rcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history where income_id='$userid' and position='right' and description='Carry Forward BV' and status='0'"));


$tot_lcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history where income_id='$userid' and position='left' and description='Carry Forward BV' and status='0'"));
$tot_rcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history where income_id='$userid' and position='right' and description='Carry Forward BV' and status='0'"));


$tot_lcfg=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history_repurchase where income_id='$userid' and position='left' and description='Carry Forward BV' and status='0'"));
$tot_rcfg=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history_repurchase where income_id='$userid' and position='right' and description='Carry Forward BV' and status='0'"));

$reptot_lcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pair) as lcf from manage_bv_history where income_id='$userid' and position='left'  and status='0'"));
$reptot_rcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(pair) as rcf from manage_bv_history where income_id='$userid' and position='right' and status='0'"));

 // print_r($_SESSION);die();
 
$total_associate_left=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT id from user_registration where user_id IN (SELECT down_id FROM level_income_binary WHERE income_id = '$userid' AND leg = 'left') and user_rank_name!='Free User' "));
$total_associate_right=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT id from user_registration where user_id IN (SELECT down_id FROM level_income_binary WHERE income_id = '$userid' AND leg = 'right') and user_rank_name!='Free User' ")); 

$total_associate_left1=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT id from user_registration where user_id IN (SELECT down_id FROM level_income_binary WHERE income_id = '$userid' AND leg = 'left') and user_rank_name='Free User' "));
$total_associate_right1=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT id from user_registration where user_id IN (SELECT down_id FROM level_income_binary WHERE income_id = '$userid' AND leg = 'right') and user_rank_name='Free User' ")); 


$total_associate_leftg=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT id from user_registration where user_id IN (SELECT down_id FROM level_income_binary2 WHERE income_id = '$userid' AND leg = 'left') and user_rank_name!='Free User'  "));
$total_associate_rightg=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT id from user_registration where user_id IN (SELECT down_id FROM level_income_binary2 WHERE income_id = '$userid' AND leg = 'right') and user_rank_name!='Free User' ")); 


$lad=date('Y-m-d',strtotime($tod.'-15 days'));

 //  this code is total bonus income //

$total_bonus=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total_amt from closing_credit_debit where user_id='$userid'"));

$date = new DateTime('now');

$date->modify('last day of this month');

$lastdate= $date->format('Y-m-d');

$querys1_rank=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalleftamount from manage_bv_history1 where income_id='$userid' and description!='Next Pair Forwarded' and position='left' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and description!='Carry Forword PV Edit By Admin'"));

$leftamt_rank=$querys1_rank['totalleftamount'];

$querys2_rank=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalrytamount from manage_bv_history1 where income_id='$userid' and description!='Next Pair Forwarded' and position='right' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and description!='Carry Forword PV Edit By Admin'"));

$rytamt_rank=$querys2_rank['totalrytamount'];




$currentMonthStartDate = date('Y-m-01');
$currentMonthEndDate = date('Y-m-t');

$querys1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalleftamount from manage_bv_history_repurchase where income_id='$userid' and position='left' and description!='Lost BV' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and date>='$currentMonthStartDate' and date<='$currentMonthEndDate' and purchase_type=0"));

$leftamt_bv=$querys1['totalleftamount'];

if ($leftamt_bv>0) {

   $leftamt_bv=$leftamt_bv;

}else{

   $leftamt_bv=0; 

}

$querys12=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalrightamount from manage_bv_history_repurchase where income_id='$userid' and position='right' and description!='Lost BV' and description!='Carry Forward BV' and description!='Royalty PV Distribution' and date>='$currentMonthStartDate' and date<='$currentMonthEndDate' and purchase_type=0"));

$rightamt_bv=$querys12['totalrightamount'];

if ($rightamt_bv>0) {

   $rightamt_bv=$rightamt_bv;

}else{

   $rightamt_bv=0; 

}


?>

          <div id="app"></div>

     
          <div class="row">

            <div class="col-md-12 no-right-padding">

                   <!--    <div class="desc" style="background: url(images/timer.jpg) 0% 85%;;padding: 10px 20px; font-size: 19px;color: #fff;border-radius: 3px;font-weight: initial;margin-bottom: 11px;text-align: center;">

                      <h2 style="color: #fff; padding-bottom: 14px;font-size: 17px;border-bottom: 1px solid #efefef;text-align: center;letter-spacing: 2px;">Next Re-Order Time</h2>

             <?php

                                   $date = date('Y-m-d');

       

             ?>

                      <center><h1 style="color: #fff; font-family: 'Bree Serif', serif !important;" id="demo"></h1></center>

                      <script>

                                    var countDownDate = new Date("<?php echo date("Y-m-d H:i:s", strtotime($lastdate));?>").getTime();

                                    var x = setInterval(function() {

                                    var now = new Date().getTime();

                                    var distance = countDownDate-now;

                                    var days = Math.floor(distance / (1000 * 60 * 60 * 24));

                                    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));

                                    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

                                    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                    document.getElementById("demo").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";

                                    if (distance < 0) {

                                                clearInterval(x);

                                                document.getElementById("demo").innerHTML = "EXPIRED";

                                            }

                            }, 1000);

                  </script>

 </div>  --> 

                  </section>

                       </div></div>
             
          
                              <div class="row">
                              
                               <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom corl10">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                      

                                          <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Total Income</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> <?php if($allincome=='' || $allincome==0) { echo '0.00'; } else  { echo number_format($allincome,2); } ?></span></h2>

                                       

                                    </div>

                                </div>

                            </div>
                                <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                      

                                          <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Today Income</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> <?php if($todayincome=='' || $todayincome==0) { echo '0.00'; } else  { echo number_format($todayincome,2); } ?></span></h2>

                                       

                                    </div>

                                </div>

                            </div>
                         <?php

$self_income1=$self_income['total5']+$self_income['ad_charge']+$self_income['tds_charge'];
 ?>
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Self Purchasing<br> Bonus</p>

  <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> <?php if($self_income['total5']=='' || $self_income['total5']==0) { echo '0.00'; } else  { echo number_format($self_income1,2); } ?></span></h2>

                                       

                                    </div>

                                </div>
                             </div>
                             
                              <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl10">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Super Sponsor Bonus</p>

                                     <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

<?php if($super_sponsor_income['total5']=='' || $super_sponsor_income['total5']==0) { echo '0.00'; }

                                               else  { echo number_format($super_sponsor_income['total5']+$super_sponsor_income['ad_charge']+$super_sponsor_income['tds_charge'],2); } ?></span></h2>


                                    </div>

                                </div>

                            </div>
                             
                             
                                <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl10">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Sponsor Bonus</p>

                                     <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

<?php if($sponsor_income['total5']=='' || $sponsor_income['total5']==0) { echo '0.00'; }

                                               else  { echo number_format($sponsor_income['total5']+$sponsor_income['ad_charge']+$sponsor_income['tds_charge'],2); } ?></span></h2>


                                    </div>

                                </div>

                            </div>
                            
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl10">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Level Bonus</p>

                                     <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

<?php if($level_income['total5']=='' || $level_income['total5']==0) { echo '0.00'; }

                                               else  { echo number_format($level_income['total5']+$level_income['ad_charge']+$level_income['tds_charge'],2); } ?></span></h2>


                                    </div>

                                </div>

                            </div>
                             
                           <div  class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Silver Matching Bonus</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

<?php if($binary_earning['total5']=='' || $binary_earning['total5']==0) { echo '0.00'; }

                                               else  { echo number_format($binary_earning['total5']+$binary_earning['ad_charge']+$binary_earning['tds_charge']); } ?></span></h2>

                                       

                                    </div>

                                </div>

                            </div><!-- end col -->
                          
                            <div  class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Gold Matching Bonus</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

<?php if($binary_earning_gold['total5']=='' || $binary_earning_gold['total5']==0) { echo '0.00'; }

                                               else  { echo number_format($binary_earning_gold['total5']+$binary_earning_gold['ad_charge']+$binary_earning_gold['tds_charge']); } ?></span></h2>

                                       

                                    </div>

                                </div>

                            </div>
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Rank Bonus</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterups"> 

                                            <?php if($rank_income['total5']=='' || $rank_income['total5']==0) { echo '0.00'; }

                                               else  { echo $rank_income['total5']+$rank_income['tds_charge']; } ?></span></h2>

                                       

                                    </div>

                                </div>

                            </div>
                            
                            
                             <?php   
                                $start1=date('Y-m-d');
                                $end1=date('Y-m-t');
                            
                        $month_ini =  date('Y-m-d', strtotime('first day of this month'));    
                                
                           $month_end = date('Y-m-d', strtotime('last day of this month'));

                            // echo "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and (ttype='Repurchase Matching Income' || ttype='Repurchase Level Income' || ttype='Roality Income' || ttype='Delivery Benefit') and status=0 and receive_date between '$month_ini' and '$month_end'"; die;

                                //$this_month_payout=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and (ttype='Repurchase Matching Income' || ttype='Repurchase Level Income' || ttype='Roality Income') and receive_date between '$start1' and '$end1'"));
                       // $this_month_payout=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and (ttype='Repurchase Matching Income' || ttype='Repurchase Level Income' || ttype='Roality Income' || ttype='Delivery Benefit') and status=0"));
                       
                       //  $this_month_payout=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66,sum(admin_charge) as ad_charge,sum(tds) as tds_charge from credit_debit where user_id='$userid' and (ttype='Repurchase Matching Income' || ttype='Repurchase Level Income' || ttype='Roality Income' || ttype='Delivery Benefit') and status=0 and receive_date between '$month_ini' and '$month_end' and status=0"));
                          
                       $this_month_payout=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(credit_amt) as total66 from closing_credit_debit where user_id='$userid' and payout_type=1 and receive_date between '$month_ini' and '$month_end' order by id desc"));
                        ?>
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl10">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">This Month Payout</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

                                            <?php if($this_month_payout['total66']=='' || $this_month_payout['total66']==0) { echo '0.00'; }

                                               else  { echo number_format($this_month_payout['total66']+$this_month_payout['ad_charge']+$this_month_payout['tds_charge'],2); } ?></span></h2>

                                       

                                    </div>

                                </div>

                            </div>                            
                            
                     
                             <div class="col-lg-3 col-md-6">

                               <div class="card-box widget-box-two widget-two-custom bg-green corl10">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Active Team<br></p>

                                        <h4 class=""><span><i class=""></i>

                                         [Group A: <?php echo $total_associate_left; ?> : Group B: <?php echo $total_associate_right; ?>]

                                         </span></h4>

                                    </div>

                                </div>

                            </div> 
                            <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-green corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics"> Inactive Team</p>
                                        <br>
                                        <h4 class=""><span><i class=""></i>

                                            [Group A: <?php echo $total_associate_left1; ?> : Group B: <?php echo $total_associate_right1; ?>]

                                         </span></h4>

                                       

                                    </div>

                                </div>

                            </div>
                  <?php
                        $selfrepurchase=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pp) as totalbv from amount_detail where user_id='$userid' and buy_type='First Buy'"));

                        $selfrepbv=$selfrepurchase['totalbv'];
                        
                        if ($selfrepbv>0) {
                        
                           $selfrepbv=$selfrepbv;
                        
                        }else{
                        
                           $selfrepbv=0; 
                        
                        }
                        ?>
                            <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Self Purchase PV</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

                       <?php if($selfrepbv=='' || $selfrepbv==0) { echo '0.00'; }

                                               else  { echo number_format($selfrepbv); } ?></span></h2>

                                    </div>

                                </div>

                            </div>
                                   
                     <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-yellow corl10">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Total PV</p>

                                        <h4><span><i class=""></i>

                                        [Group A: <?php echo $leftamt; ?> : Group B: <?php echo $rightamt; ?>]

                                         </span></h4>

                                       

                                    </div>

                                </div>

                            </div>     

                                 
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-red corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Carry Forward PV</p>

                                        <h4 class=""><span><i class=""></i>

 [Group A: <?php 

if ($tot_lcf['lcf']=='' ) {

 echo "0";

}else{

 echo $tot_lcf['lcf'];

}

  ?> : Group B: <?php 


if ($tot_rcf['rcf']=='') {

 echo "0";

}else{

 echo $tot_rcf['rcf'];

}

  ?>]


                                         </span></h4>
                                         </div>
                                </div>
                              </div> 
                          <?php
$tot_fresh_lcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history where income_id='$userid' and position='left' and description!='Carry Forward BV' and status='0'"));
$tot_fresh_rcf=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history where income_id='$userid' and position='right' and description!='Carry Forward BV' and status='0'"));

?>
                              
                              
                              <div class="col-lg-3 col-md-6">

                               <div class="card-box widget-box-two widget-two-custom bg-green corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Fresh PV </p>

                                        <h4 class=""><span><i class=""></i>

 [Group A: <?php 

if ($tot_fresh_lcf['lcf']=='' ) {

 echo "0";

}else{

 echo $tot_fresh_lcf['lcf'];

}

  ?> : Group B: <?php 


if ($tot_fresh_rcf['rcf']=='') {

 echo "0";

}else{

 echo $tot_fresh_rcf['rcf'];

}

  ?>]


                                         </span></h4>
                                         </div>
                                </div>
                              </div>    
                               
                              <?php
                        $selfrepurchase1=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pp) as totalbv from amount_detail where user_id='$userid' and buy_type='Repurchase'"));

                        $selfrepbv1=$selfrepurchase1['totalbv'];
                        
                        if ($selfrepbv1>0) {
                        
                           $selfrepbv1=$selfrepbv1;
                        
                        }else{
                        
                           $selfrepbv1=0; 
                        
                        }
                        ?>
                            <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bLeft:qua corl11">

                                    <i class="mdi mdi-currency-inr widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Self Purchase BV</p>

                                        <h2 class=""><span><i class=""></i></span> <span data-plugin="counterup"> 

                       <?php if($selfrepbv1=='' || $selfrepbv1==0) { echo '0.00'; }

                                               else  { echo number_format($selfrepbv1); } ?></span></h2>

                                    </div>

                                </div>

                            </div>
                                   
                              <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-yellow corl10">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Total BV</p>

                                        <h4><span><i class=""></i>

                                        [Group A: <?php echo $leftamtg; ?> : Group B: <?php echo $rightamtg; ?>]

                                         </span></h4>

                                       

                                    </div>

                                </div>

                            </div> 
                                    
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-red corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Carry Forward BV</p>

                                        <h4 class=""><span><i class=""></i>

 [Group A: <?php 

if ($tot_lcfg['lcf']=='' ) {

 echo "0";

}else{

 echo $tot_lcfg['lcf'];

}

  ?> : Group B: <?php 


if ($tot_rcfg['rcf']=='') {

 echo "0";

}else{

 echo $tot_rcfg['rcf'];

}

  ?>]


                                         </span></h4>
                                         </div>
                                </div>
                              </div>
                              
<?php
$tot_fresh_lcfb=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history_repurchase where income_id='$userid' and position='left' and description!='Carry Forward BV' and status='0'"));
$tot_fresh_rcfb=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history_repurchase where income_id='$userid' and position='right' and description!='Carry Forward BV' and status='0'"));

?>
                              
                              
                              <div class="col-lg-3 col-md-6">

                               <div class="card-box widget-box-two widget-two-custom bg-green corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Fresh BV </p>

                                        <h4 class=""><span><i class=""></i>

 [Group A: <?php 

if ($tot_fresh_lcfb['lcf']=='' ) {

 echo "0";

}else{

 echo $tot_fresh_lcfb['lcf'];

}

  ?> : Group B: <?php 


if ($tot_fresh_rcfb['rcf']=='') {

 echo "0";

}else{

 echo $tot_fresh_rcfb['rcf'];

}

  ?>]


                                         </span></h4>
                                         </div>
                                </div>
                              </div>  
<?php 
$querys1gold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalleftamount from manage_bv_history_gold where income_id='$userid' and position='left' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty BV Distribution'"));

$leftamtgold=$querys1gold['totalleftamount'];
if ($leftamtgold>0) {
   $leftamtgold=$leftamtgold;
}else{
   $leftamtgold=0; 
}

$querys12gold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(bv) as totalrightamount from manage_bv_history_gold where income_id='$userid' and position='right' and description!='Next Pair Forwarded' and description!='Carry Forward BV' and description!='Royalty BV Distribution'"));

$rightamtgold=$querys12gold['totalrightamount'];

if ($rightamtgold>0) {
   $rightamtgold=$rightamtgold;
}else{
   $rightamtgold=0; 
}

?>                              
                                  <div class="col-lg-3 col-md-6">
                                <div class="card-box widget-box-two widget-two-custom bg-yellow corl10">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Total Gold</p>

                                        <h4><span><i class=""></i>

                                        [Group A: <?php echo $leftamtgold; ?> : Group B: <?php echo $rightamtgold; ?>]

                                         </span></h4>

                                       

                                    </div>

                                </div>

                            </div> 
<?php 
$tot_lcfgold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history_gold where income_id='$userid' and position='left' and description='Carry Forward BV' and status='0'"));
$tot_rcfgold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history_gold where income_id='$userid' and position='right' and description='Carry Forward BV' and status='0'"));


?>                              
         
                             <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-red corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Carry Forward Gold</p>

                                        <h4 class=""><span><i class=""></i>

 [Group A: <?php 

if ($tot_lcfgold['lcf']=='' ) {

 echo "0";

}else{

 echo $tot_lcfgold['lcf'];

}

  ?> : Group B: <?php 


if ($tot_rcfgold['rcf']=='') {

 echo "0";

}else{

 echo $tot_rcfgold['rcf'];

}

  ?>]


                                         </span></h4>
                                         </div>
                                </div>
                              </div>
                              
<?php
$tot_fresh_lcfgold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as lcf from manage_bv_history_gold where income_id='$userid' and position='left' and description!='Carry Forward BV' and status='0'"));
$tot_fresh_rcfgold=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT sum(bv) as rcf from manage_bv_history_gold where income_id='$userid' and position='right' and description!='Carry Forward BV' and status='0'"));

?>
                              
                              
                              <div class="col-lg-3 col-md-6">

                               <div class="card-box widget-box-two widget-two-custom bg-green corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Fresh Gold </p>

                                        <h4 class=""><span><i class=""></i>

 [Group A: <?php 

if ($tot_fresh_lcfgold['lcf']=='' ) {

 echo "0";

}else{

 echo $tot_fresh_lcfgold['lcf'];

}

  ?> : Group B: <?php 


if ($tot_fresh_rcfgold['rcf']=='') {

 echo "0";

}else{

 echo $tot_fresh_rcfgold['rcf'];

}

  ?>]


                                         </span></h4>
                                         </div>
                                </div>
                              </div>  
                         <!--   <div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-yellow corl10">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Total Current <br> Month BV</p>

                                        <h4><span><i class=""></i>

                                        [Group A: <?php echo $leftamt_bv; ?> : Group B: <?php echo $rightamt_bv; ?>]

                                         </span></h4>

                                       

                                    </div>

                                </div>

                            </div>     
                      -->
                            
                          
                            
                            
            <?php
            $total_month_bv=mysqli_fetch_array(mysqli_query($GLOBALS["___mysqli_ston"], "select sum(pair) as totalbv from self_bv_history where user_id='$userid'"));
            $total_month_bv1=$total_month_bv['totalbv'];
            ?>
                            
                            
                             <!--<div class="col-lg-3 col-md-6">

                                <div class="card-box widget-box-two widget-two-custom bg-yellow corl11">

                                    <i class="fa fa-certificate widget-two-icon"></i>

                                    <div class="wigdet-two-content">

                                        <p class="m-0 text-uppercase font-bold font-secondary text-overflow" title="Statistics">Last 5 Month BV</p>

                                        <h4><span><i class=""></i>

                                        [<?php if($total_month_bv1>0){ echo $total_month_bv1;}else{ echo "0";} ?>]

                                         </span></h4>

                                       

                                    </div>

                                </div>

                            </div>     -->
 
</div>



                        <!-- end row -->
                <!-- end row -->


                             <div class="row">

                            <div class="col-lg-6">
                                <div class="card-box" style="height:auto;">

                                    <h4 class="m-t-0 header-title" style="color:#000"><b>Last 10 Referral </b></h4>

                                        <div class="table-responsive">

                                        <table class="table table-hover m-0 mails table-actions-bar">

                                            <thead>
                                            <tr>
                                               <th>Username</th>
                                                <th>Fullname</th>
                                                <th style="width:110px;">Register Date</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
                          $dir=1;
                          $direct=mysqli_query($GLOBALS["___mysqli_ston"], "select * from user_registration where ref_id='$userid' order by id desc limit 10");
                          while($direct_member=mysqli_fetch_array($direct)) 
                          { 
                           ?>
                                            <tr>
                                                <td><?php echo $direct_member['username'];?> </td> 
                                                <td><?php echo $direct_member['first_name']." ".$direct_member['last_name'];?> </td>
                                                <td><?php echo $direct_member['registration_date'];?> </td>
                                            </tr>
                                            <?php $dir++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="direct-sponsor-member-report.php">
                                        <button class="btn btn-success" style="margin-top: 10px;">View All</button></a>
                                </div>
                            </div>
                            <!-- end col -->



                             <div class="col-lg-6">
                                <div class="card-box" style="height:auto;">
                                    <h4 class="m-t-0 header-title" style="color:#000"><b>Last 10 Transactions</b></h4>
                                        <div class="table-responsive">
                                        <table class="table table-hover m-0 mails table-actions-bar">
                                          <thead>
                                            <tr>
                                                <th style="width: 200px;">Transaction type</th>
                                                <th>Receive date</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
                                            $dir1=1;
                          $direct1=mysqli_query($GLOBALS["___mysqli_ston"], "select * from credit_debit where user_id='$userid' order by id desc limit 10");
                          while($direct_member1=mysqli_fetch_array($direct1)) 
                          { ?>
                                            <tr>
                                                <td><?php echo str_replace("Income","Bonus",$direct_member1['ttype']);?> </td> 
                                                <td><?php echo $direct_member1['receive_date'];?></td>
                                            </tr>
                                            <?php $dir++;} ?>

                                            </tbody>
                                        </table>
                                    </div>

                                    <a href="ewallet-transaction-history.php" ><button class="btn btn-success" style="margin-top: 10px;">View All</button></a>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
          </div> <!-- container -->
                </div> <!-- content -->
                

        
            <?php 

   if(isset($_POST['btnSubmit'])){
        mysqli_query($GLOBALS["___mysqli_ston"],"INSERT INTO `termsandcondition` (`user_id`, `date`, `status`) VALUES ('".$f['user_id']."','$date','1')"); 
   }
?>            
                
<?php

$date = date('Y-m-d');
$check_terms=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "select * from termsandcondition where user_id='$userid' and status=1"));
//echo $check_terms; die;
?>

        
                
 <?php  include("includes/footer.php"); ?>
 </div>

            <!-- ============================================================== -->

            <!-- End Right content here -->
            <!-- ============================================================== -->
 </div>
        <!-- END wrapper -->

        <!-- jQuery  -->

        <script src="js/jquery.min.js"></script>

        <script src="js/bootstrap.min.js"></script>

        <script src="js/metisMenu.min.js"></script>

        <script src="js/waves.js"></script>

        <script src="js/jquery.slimscroll.js"></script>



        <!-- Counter js  -->

        <script src="js/jquery.waypoints.min.js"></script>

        <script src="js/jquery.counterup.min.js"></script>



        <!--C3 Chart-->

        <script type="text/javascript" src="js/d3.min.js"></script>

        <script type="text/javascript" src="js/c3.min.js"></script>



        <!--Echart Chart-->

    <script src="js/echarts-all.js"></script>



        <!-- Dashboard init -->

        <script src="js/jquery.dashboard.js"></script>



        <!-- App js -->

        <script src="js/jquery.core.js"></script>

        <script src="js/jquery.app.js"></script>



<script type="text/javascript" src="js/squareCountDownClock.js"></script>

    <script>
		   $('#popupmodal').modal('show')
	</script>


       <script>
		    $('#popupmodal5').modal('show')
		</script>
		
			


    <script type="text/javascript">

        $(document).ready(function(){

            dt = new Date();



    

   var date = new Date();

            var time = new Date(date.getTime());

            time.setMonth(date.getMonth() + 1);

            time.setDate(0);

            var days =time.getDate() > date.getDate() ? time.getDate() - date.getDate() : 0;

                     

                   

        dt.setDate(dt.getDate() + days);
        
        dt.setHours(24);
        
        dt.setMinutes(0);
        
        dt.setSeconds(0);



            $('#app').squareCountDownClock({

                countdownDate: dt,

                topColor: 'gold',//orange,red,yellow

                innerLabelColor: 'skyblue'

            }).startTimer();

        });



    </script>
    <script>
        // Set the date we're counting down to
      //  var countDownDate = new Date("mar 13, 2022 00:00:00").getTime();
     var countDownDate = new Date("<?php echo date("Y-m-d H:i:s", strtotime($activation.'+90 days'));?>").getTime();
        var x = setInterval(function() {
          var now = new Date().getTime();
          var distance = countDownDate - now;
          var days = Math.floor(distance / (1000 * 60 * 60 * 24));
          var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          var seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
          document.getElementById("countdownTimer").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
          if (distance < 0) {
            clearInterval(x);
            document.getElementById("countdownTimer").innerHTML = "EXPIRED";
          }
        }, 1000);
        </script>

    </body>

</html>