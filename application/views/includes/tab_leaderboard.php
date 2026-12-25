<div class="row" style="margin-top: 20px">
  <div class="col-xs-12 leaderbook">
    <div class="box-body2" style="background: #fff">
      <div class="nav-tabs-custom">
        <div style="overflow-x: auto;overflow-y: hidden">
          <ul class="nav nav-tabs" style="width: 640px">
            <!-- <li class="active"><a href="#overall" data-toggle="tab">Points</a></li>
            <li><a href="#complete" data-toggle="tab">Client</a></li>
            <li><a href="#pending" data-toggle="tab">Partner</a></li> -->
            <li class="active"><a href="#bingoapi" data-toggle="tab">Bingo (API)</a></li>
            <li><a href="#bingopolis" data-toggle="tab">Bingo (Case)</a></li>
            <!-- <li><a href="#klaims" data-toggle="tab">Klaim</a></li> -->
          </ul>
        </div>
        <div class="tab-content">
          <div class="tab-pane" id="overall">

            <?php if (sizeof($leaderboard_points) > 0) {
              $usr = $leaderboard_points[0];
            ?>
              <div class="pull-left card-winner desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 col-sm-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 col-sm-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 col-sm-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_points) > 1) {
              $usr = $leaderboard_points[1];
            ?>
              <div class="pull-left card-top desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_points) > 2) {
              $usr = $leaderboard_points[2];
            ?>
              <div class="pull-left card-leader desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>
            <!-- here start -->
            <div class="row overflow-auto">
              <input type="hidden" id="prizeCount" name="prizeCount" value="3" />
              <div class="col-md-12 mobile" style="position: inline;width: 100%;">
                <a href="javascript:void(0)" class="nav-arrow">
                  <span class="fa fa-chevron-left"></span>
                </a>
                <center>
                  <div class="prizeDiv" data-idx="0" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_points) > 0) {
                      $usr = $leaderboard_points[0];
                    ?>
                      <div class="pull-right card-winner2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 col-sm-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 col-sm-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 col-sm-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="1" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_points) > 1) {
                      $usr = $leaderboard_points[1];
                    ?>
                      <div class="pull-right card-top2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="2" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_points) > 2) {
                      $usr = $leaderboard_points[2];
                    ?>
                      <div class="pull-right card-leader">
                        <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                </center>
                <a href="javascript:void(0)" class="nav-arrow2">
                  <span class="fa fa-chevron-right"></span>
                </a>
              </div>
            </div>
            <!-- here end -->
            <div class="clear"></div>
            <br />
            <div style="overflow: auto;">
              <table id="histTable" class="table table-hover">
                <thead>
                  <tr>
                    <th class="text-center" width="8%">#</th>
                    <th>Nama</th>
                    <th width="20%" data-breakpoints="xs sm">Jumlah Client</th>
                    <th width="20%" data-breakpoints="xs sm">Jumlah Partner</th>
                    <th width="20%" data-breakpoints="xs sm">Total Point</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  foreach ($leaderboard_points as $r) {
                  ?>
                    <tr>
                      <td align="center"><?php echo $i ?></td>
                      <td><?php echo $r->employee_name ?></td>
                      <td><?php echo number_format($r->jml_clients) ?></td>
                      <td><?php echo number_format($r->jml_partners) ?></td>
                      <td><?php echo number_format($r->tmp_poin) ?> Poin</td>
                    </tr>
                  <?php
                    $i++;
                  }
                  ?>
                </tbody>
              </table>
            </div>

          </div>

          <div class="tab-pane" id="complete">
            <?php if (sizeof($leaderboard_clients) > 0) {
              $usr = $leaderboard_clients[0];
            ?>
              <div class="pull-left card-winner desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_clients) > 1) {
              $usr = $leaderboard_clients[1];
            ?>
              <div class="pull-left card-top desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_clients) > 2) {
              $usr = $leaderboard_clients[2];
            ?>
              <div class="pull-left card-leader desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>
            <!-- here start -->
            <div class="row overflow-auto">
              <input type="hidden" id="prizeCount" name="prizeCount" value="3" />
              <div class="col-md-12 mobile" style="position: inline;width: 100%;">
                <a href="javascript:void(0)" class="nav-arrow">
                  <span class="fa fa-chevron-left"></span>
                </a>
                <center>
                  <div class="prizeDiv" data-idx="0" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_clients) > 0) {
                      $usr = $leaderboard_clients[0];
                    ?>
                      <div class="pull-right card-winner2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="1" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_clients) > 1) {
                      $usr = $leaderboard_clients[1];
                    ?>
                      <div class="pull-right card-top2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="2" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_clients) > 2) {
                      $usr = $leaderboard_clients[2];
                    ?>
                      <div class="pull-right card-leader">
                        <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                </center>
                <a href="javascript:void(0)" class="nav-arrow2">
                  <span class="fa fa-chevron-right"></span>
                </a>
              </div>
            </div>
            <!-- here end -->
            <div class="clear"></div>
            <br />
            <div style="overflow: auto;">
              <table id="apvTable" class="table table-hover">
                <thead>
                  <tr>
                    <th class="text-center" width="8%">#</th>
                    <th>Nama</th>
                    <th width="20%" data-breakpoints="xs sm">Jumlah Client</th>
                    <th width="20%" data-breakpoints="xs sm">Jumlah Partner</th>
                    <th width="20%" data-breakpoints="xs sm">Total Point</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  foreach ($leaderboard_clients as $r) {
                  ?>
                    <tr>
                      <td align="center"><?php echo $i ?></td>
                      <td><?php echo $r->employee_name ?></td>
                      <td><?php echo number_format($r->jml_clients) ?></td>
                      <td><?php echo number_format($r->jml_partners) ?></td>
                      <td><?php echo number_format($r->tmp_poin) ?> Poin</td>
                    </tr>
                  <?php
                    $i++;
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="pending">
            <?php if (sizeof($leaderboard_partners) > 0) {
              $usr = $leaderboard_partners[0];
            ?>
              <div class="pull-left card-winner desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_partners) > 1) {
              $usr = $leaderboard_partners[1];
            ?>
              <div class="pull-left card-top desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_partners) > 2) {
              $usr = $leaderboard_partners[2];
            ?>
              <div class="pull-left card-leader desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>
            <!-- here start -->
            <div class="row overflow-auto">
              <input type="hidden" id="prizeCount" name="prizeCount" value="3" />
              <div class="col-md-12 mobile" style="position: inline;width: 100%;">
                <a href="javascript:void(0)" class="nav-arrow">
                  <span class="fa fa-chevron-left"></span>
                </a>
                <center>
                  <div class="prizeDiv" data-idx="0" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_partners) > 0) {
                      $usr = $leaderboard_partners[0];
                    ?>
                      <div class="pull-right card-winner2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="1" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_partners) > 1) {
                      $usr = $leaderboard_partners[1];
                    ?>
                      <div class="pull-right card-top2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="2" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_partners) > 2) {
                      $usr = $leaderboard_partners[2];
                    ?>
                      <div class="pull-right card-leader">
                        <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Points</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->tmp_poin) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                </center>
                <a href="javascript:void(0)" class="nav-arrow2">
                  <span class="fa fa-chevron-right"></span>
                </a>
              </div>
            </div>
            <!-- here end -->
            <div class="clear"></div>
            <br />
            <table id="pdgTable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th data-breakpoints="xs">Nama</th>
                  <th width="20%">Jumlah Client</th>
                  <th width="20%" data-breakpoints="xs">Jumlah Partner</th>
                  <th width="20%" data-breakpoints="xs">Total Point</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leaderboard_partners as $r) {
                ?>
                  <tr>
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo number_format($r->jml_clients) ?></td>
                    <td><?php echo number_format($r->jml_partners) ?></td>
                    <td><?php echo number_format($r->tmp_poin) ?> Poin</td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>

          <div class="tab-pane active" id="bingoapi">

            <?php if (sizeof($leaderboard_api) > 0) {
              $usr = $leaderboard_api[0];
            ?>
              <div class="pull-left card-winner desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">API</span><br />
                      <span style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_api) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_api) > 1) {
              $usr = $leaderboard_api[1];
            ?>
              <div class="pull-left card-top desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">API</span><br />
                      <span style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_api) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_api) > 2) {
              $usr = $leaderboard_api[2];
            ?>
              <div class="pull-left card-leader desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">API</span><br />
                      <span style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_api) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>
            <!-- here start -->
            <div class="row overflow-auto">
              <input type="hidden" id="prizeCount" name="prizeCount" value="3" />
              <div class="col-md-12 mobile" style="position: inline;width: 100%;">
                <a href="javascript:void(0)" class="nav-arrow">
                  <span class="fa fa-chevron-left"></span>
                </a>
                <center>
                  <div class="prizeDiv" data-idx="0" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_api) > 0) {
                      $usr = $leaderboard_api[0];
                    ?>
                      <div class="pull-right card-winner2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">API</span><br />
                              <span style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_api) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="1" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_api) > 1) {
                      $usr = $leaderboard_api[1];
                    ?>
                      <div class="pull-right card-top2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">API</span><br />
                              <span style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_api) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="2" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_api) > 2) {
                      $usr = $leaderboard_api[2];
                    ?>
                      <div class="pull-right card-leader">
                        <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">API</span><br />
                              <span style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_api) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                </center>
                <a href="javascript:void(0)" class="nav-arrow2">
                  <span class="fa fa-chevron-right"></span>
                </a>
              </div>
            </div>
            <!-- here end -->
            <div class="clear"></div>
            <br />
            <table id="bingotable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th >Nama</th>
                  <th width="20%" data-breakpoints="xs sm">Jumlah Client</th>
                  <th width="20%" data-breakpoints="xs sm">Jumlah Partner</th>
                  <th width="20%">Total API</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leaderboard_api as $r) {
                ?>
                  <tr>
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo number_format($r->jml_clients) ?></td>
                    <td><?php echo number_format($r->jml_partners) ?></td>
                    <td><?php echo number_format($r->total_api) ?></td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>

          <div class="tab-pane" id="bingopolis">

            <?php if (sizeof($leaderboard_polis) > 0) {
              $usr = $leaderboard_polis[0];
            ?>
              <div class="pull-left card-winner desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Polis</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_nasabah) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_polis) > 1) {
              $usr = $leaderboard_polis[1];
            ?>
              <div class="pull-left card-top desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Polis</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_nasabah) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_polis) > 2) {
              $usr = $leaderboard_polis[2];
            ?>
              <div class="pull-left card-leader desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Polis</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_nasabah) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>
            <!-- here start -->
            <div class="row overflow-auto">
              <input type="hidden" id="prizeCount" name="prizeCount" value="3" />
              <div class="col-md-12 mobile" style="position: inline;width: 100%;">
                <a href="javascript:void(0)" class="nav-arrow">
                  <span class="fa fa-chevron-left"></span>
                </a>
                <center>
                  <div class="prizeDiv" data-idx="0" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_polis) > 0) {
                      $usr = $leaderboard_polis[0];
                    ?>
                      <div class="pull-right card-winner2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Polis</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_nasabah) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="1" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_polis) > 1) {
                      $usr = $leaderboard_polis[1];
                    ?>
                      <div class="pull-right card-top2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Polis</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_nasabah) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="2" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_polis) > 2) {
                      $usr = $leaderboard_polis[2];
                    ?>
                      <div class="pull-right card-leader">
                        <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Polis</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_nasabah) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                </center>
                <a href="javascript:void(0)" class="nav-arrow2">
                  <span class="fa fa-chevron-right"></span>
                </a>
              </div>
            </div>
            <!-- here end -->
            <div class="clear"></div>
            <br />
            <table id="bingo2table" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th>Nama</th>
                  <th width="20%" data-breakpoints="xs sm">Jumlah Client</th>
                  <th width="20%" data-breakpoints="xs sm">Jumlah Partner</th>
                  <th width="20%">Jumlah Polis</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leaderboard_polis as $r) {
                ?>
                  <tr>
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo number_format($r->jml_clients) ?></td>
                    <td><?php echo number_format($r->jml_partners) ?></td>
                    <td><?php echo number_format($r->jml_nasabah) ?></td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>
          <div class="tab-pane" id="klaims">

            <?php if (sizeof($leaderboard_klaim) > 0) {
              $usr = $leaderboard_klaim[0];
            ?>
              <div class="pull-left card-winner desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Klaim</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_klaim) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_klaim) > 1) {
              $usr = $leaderboard_klaim[1];
            ?>
              <div class="pull-left card-top desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Klaim</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_klaim) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>

            <?php if (sizeof($leaderboard_klaim) > 2) {
              $usr = $leaderboard_klaim[2];
            ?>
              <div class="pull-left card-leader desktop">
                <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                <center>
                  <div style="width: 260px;height: 40.44px;">
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                    </div>
                    <div class="col-md-4 text-left">
                      <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                      <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Klaim</span><br />
                      <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_klaim) ?></span>
                    </div>

                  </div>
                </center>
              </div>
            <?php } ?>
            <!-- here start -->
            <div class="row overflow-auto">
              <input type="hidden" id="prizeCount" name="prizeCount" value="3" />
              <div class="col-md-12 mobile" style="position: inline;width: 100%;">
                <a href="javascript:void(0)" class="nav-arrow">
                  <span class="fa fa-chevron-left"></span>
                </a>
                <center>
                  <div class="prizeDiv" data-idx="0" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_klaim) > 0) {
                      $usr = $leaderboard_klaim[0];
                    ?>
                      <div class="pull-right card-winner2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no1.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Klaim</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_klaim) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="1" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_klaim) > 1) {
                      $usr = $leaderboard_klaim[1];
                    ?>
                      <div class="pull-right card-top2">
                        <img src="<?php echo base_url() ?>dist/img/medal_no2.png" height="134px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Klaim</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_klaim) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                  <div class="prizeDiv" data-idx="2" style="width: 100px;display:inline;">
                    <?php if (sizeof($leaderboard_klaim) > 2) {
                      $usr = $leaderboard_klaim[2];
                    ?>
                      <div class="pull-right card-leader">
                        <img src="<?php echo base_url() ?>dist/img/medal_no3.png" height="132px" style="top:-12px;right:-18px;position:absolute" />
                        <img src="<?php echo base_url() ?>uploads/profile/<?php echo $usr->Photo ?>" style="width: 65px;height: 65px;border-radius: 100%" />
                        <p style="font-family: Montserrat;font-size: 20px;font-weight: 700;margin-top:10px;margin-bottom:0px;line-height: 24.38px;"><?php echo $usr->employee_name ?></p>
                        <p style="font-family: Montserrat;font-size: 12px;font-weight: 400;line-height: 14.63px;"><?php echo $usr->Position ?></p>
                        <center>
                          <div style="width: 260px;height: 40.44px;">
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_people_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Client</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_clients) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_partner_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Partner</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->jml_partners) ?></span>
                            </div>
                            <div class="col-md-4 text-left">
                              <img src="<?php echo base_url() ?>dist/img/icon_points_sm.png" height="15px" />
                              <span style="font-family: Montserrat;font-size: 10px;font-weight: 400;line-height: 12.19px;color:#C40000">Klaim</span><br />
                              <span style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;"><?php echo number_format($usr->total_klaim) ?></span>
                            </div>

                          </div>
                        </center>
                      </div>
                    <?php } ?>
                  </div>

                </center>
                <a href="javascript:void(0)" class="nav-arrow2">
                  <span class="fa fa-chevron-right"></span>
                </a>
              </div>
            </div>
            <!-- here end -->
            <div class="clear"></div>
            <br />
            <table id="histTable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th data-breakpoints="xs">Nama</th>
                  <th width="20%">Jumlah Client</th>
                  <th width="20%" data-breakpoints="xs">Jumlah Partner</th>
                  <th width="20%" data-breakpoints="xs">Total Klaim</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leaderboard_klaim as $r) {
                ?>
                  <tr>
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo number_format($r->jml_clients) ?></td>
                    <td><?php echo number_format($r->jml_partners) ?></td>
                    <td><?php echo number_format($r->total_klaim) ?></td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- <a href="<?php echo base_url(); ?>User/add_user_view"><input type="button" class="form-control" name="addBttn" id="addBttn" value="Add New"></a> -->
    </div>
  </div>
</div>