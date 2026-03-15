<section class="chat-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-body shadow p-3 mb-5 bg-white rounded">
                        <div class="head">

                            <h4 class="text-center">Support</h4>
                        </div>
                        <div class="iner_div">
                            <form id="myform" action="<?= base_url('website/chat') ?>" method="POST">
                                <?php
                                $i = 0;
                                // echo PRE;
                                // print_r($chat);die;
                                foreach ($chat as $row) {
                                    if ($i == 0) {

                                        $i = 5;
                                        $first = $row;
                                       
                                ?>
                                        <div id="chathist">
                                            <div id="triangle1" class="triangle1"></div>
                                            <div id="message1" class="message1">
                                                <span style="color:black;float:right;">
                                                    <?php echo $row['msg']; ?>
                                                </span> <br />
                                                <div>
                                                    <span style="color: black;
                                                                              background-color: #90ee9078;
                                                                              float: left;
                                                                              font-size: 10px;
                                                                              clear: both;
                                                                              padding: 9px;
                                                                              border-radius: 20px;">
                                                        <?php echo $cust_name; ?>, <?php echo $row['date']; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <br /><br />
                                            <?php
                                        } else {

                                            if ($row['uname'] != $first['uname']) {


                                            ?>
                                                <div id="triangle" class="triangle"></div>
                                                <div id="message" class="message">
                                                    <span style="color:black    ;float:left;">
                                                        <?php echo $row['msg']; ?></span> <br />
                                                    <div>
                                                        <span style="color:black;float:right; background-color: #fb3; font-size:10px;
                                                        padding: 9px;
                                                                              border-radius: 20px;clear:both;">
                                                            <?php echo $row['uname']; ?>,
                                                            <?php echo $row['date']; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <br /><br />
                                            <?php
                                            } else {

                                            ?>
                                                <div id="triangle1" class="triangle1"></div>
                                                <div id="message1" class="message1">
                                                    <span style="color:black    ;float:right;">
                                                        <?php echo $row['msg']; ?></span> <br />
                                                    <div>
                                                        <span style="color:black;float:left;background-color: #90ee9078;padding: 9px;border-radius: 20px;font-size:10px;clear:both;">
                                                            <?php echo $cust_name; ?>,
                                                            <?php echo $row['date']; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <br /><br />
                                    <?php
                                            }
                                        }
                                  $i++;  } ?>

                                        </div>


                        </div>
                        <div class="foot">
                            <table>
                                <tr>
                                    <!-- <th>
                                    <input class="input1" type="text" id="uname" name="uname" placeholder="From"></input>
                                </th> -->
                                    <th>
                                        <textarea id="msg" name="msg" class="form-control" placeholder="Type your message.."></textarea>

                                    </th>
                                    <th>
                                        <!-- <i class="fa fa-paper-plane" aria-hidden="true"><input class="btn btn-sm btn-info" type="submit" id="submit"></input></i> -->
                                        <button class="btn btn-sm btn-info" id="submit" type="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
                                    </th>
                                </tr>
                            </table>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>