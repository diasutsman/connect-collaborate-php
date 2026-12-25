<div class="row" style="margin-top: 20px">
  <div class="col-xs-12">
    <div class="box-body2 overflow-auto" style="background: #fff; padding-right: 15px">
      <br/>
      <div class="col-md-8">
      </div>
      <div class="col-md-4">
        <a href="<?php echo base_url() ?>productivity/add_alteration" class="pull-right">
          <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default">
            <b>Add new alteration</b>
          </button>
        </a>
      </div>
      <div class="clear"><br/></div>
      <table id="apiTable" class="table table-hover">
        <thead>
          <tr>
            <th class="text-center" width="8%">#</th>
            <th width="15%">Nama Nasabah</th>
            <th width="15%" data-breakpoints="xs sm">Email</th>
            <th width="15%" data-breakpoints="xs sm">Address</th>
            <th width="15%" data-breakpoints="xs sm">Date</th>
            <th width="15%">No. Polis</th>
            <th width="15%" data-breakpoints="xs sm">API</th>
            <th width="100px" data-breakpoints="xs sm">Operasi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          foreach ($nasabah as $r) {
            if ($r->stats == "A" || $r->is_alteration == 1) {
          ?>
            <tr data-index="<?php echo $i ?>">
              <td align="center"><?php echo $i ?></td>
              <td><?php echo $r->employee_name ?></td>
              <td><?php echo $r->Email ?></td>
              <td><?php echo $r->Address ?></td>
              <td><?php echo date("Y-m-d H:i:s", strtotime($r->last_update)) ?></td>
              <td><?php echo $r->nopolis ?></td>
              <td class='polis' data-id='<?php echo $r->userID ?>'><?php echo number_format(intval(str_replace(",","",str_replace(".","",$r->api))),0,",",".") ?></td>
              <td>
                <div class="btn-group">
                  <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <b>Action</b> <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu" role="menu" style="transform: translateX(-85px);">
                    <!-- <li><a href="javascript:void(0)" class="btKomisi" data-id="<?php echo $r->userID ?>">Update Status</a></li> -->
                    
                    <!-- <li><a href="<?php echo base_url(); ?>User/Chg_pass?d=<?php echo $r->userID ?>">View Detail</a></li> -->
                    <li>
                      <a style="color: #C40000;" class="btApi" data-spkj="<?php echo $r->nospkj ?>" data-nopolis="<?php echo $r->nopolis ?>" data-api="<?php echo $r->api ?>" data-nik="<?php echo $r->nik ?>" data-position="<?php echo $r->Position ?>" data-notes="<?php echo $r->notes ?>" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-ilustrasi="<?php echo $r->ilustrasi ?>" data-ktp="<?php echo $r->ktp ?>" data-bukti="<?php echo $r->bukti ?>" data-nama="<?php echo $r->employee_name ?>" href="javascript:void(0)">
                        Update API
                      </a>
                    </li>

                  </ul>
                </div>
              </td>
            </tr>
          <?php
            $i++;
            }
          }
          ?>
        </tbody>
      </table>
    <!-- <a href="<?php echo base_url(); ?>User/add_user_view"><input type="button" class="form-control" name="addBttn" id="addBttn" value="Add New"></a> -->
  </div>
</div>
</div>