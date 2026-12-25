<div class="row" style="margin-top: 20px">
  <div class="col-xs-12">
    <div class="box-body overflow-auto" style="background: #fff">
      <div class="nav-tabs-custom">
        <div class="col-md-8">
          <div style="overflow-x: auto;overflow-y: hidden">
            <ul class="nav nav-tabs" style="width: 100%; min-width: 320px;">
              <li class="active"><a href="#prospek" data-toggle="tab">Prospect</a></li>
              <li><a href="#client" data-toggle="tab">Client</a></li>
              <li><a href="#partner" data-toggle="tab">Partner</a></li>
              <li><a href="#nasabah" data-toggle="tab">Nasabah</a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-4">
          <a href="<?php echo base_url() ?>productivity/add_prospect" class="pull-right">
            <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default">
              <b>Add new prospect</b>
            </button>
          </a>
        </div>
        <div class="clear"></div>

        <div class="tab-content">
          <div class="tab-pane active" id="prospek">
            <br />
            <table id="prospekTable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th width="20%">Nama Prospek</th>
                  <th width="20%" data-breakpoints="xs sm">Email</th>
                  <th width="20%" data-breakpoints="xs sm">Address</th>
                  <th width="20%" data-breakpoints="xs sm">Date</th>
                  <th width="20%">Status</th>
                  <th width="100px" data-breakpoints="xs sm">Operasi</th>
                </tr>
              </thead>
              <tbody id="tbod_ans">
                <?php
                $i = 1;
                foreach ($prospek as $r) {
                ?>
                  <tr data-index="<?php echo $i ?>" >
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo $r->Email ?></td>
                    <td><?php echo $r->Address ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime($r->last_update)) ?></td>
                    <td><?php echo $r->status ?></td>
                    <td>
                      <div class="btn-group">
                        <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                          <b>Action</b> <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu" role="menu" style="transform: translateX(-85px);">
                          <li><a href="javascript:void(0)" class="btKomisi" data-index="<?php echo $i ?>" data-position="<?php echo $r->Position ?>" data-status="<?php echo $r->status ?>" data-id="<?php echo $r->userID ?>" data-email="<?php echo $r->Email ?>"  data-phone="<?php echo $r->Phone ?>" data-gender="<?php echo $r->Sex ?>" data-id="<?php echo $r->userID ?>" data-nama="<?php echo $r->employee_name ?>" >Update Status</a></li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Chg_pass?d=<?php echo $r->userID ?>">View Detail</a></li> -->
                          <li>
                            <a style="color: #C40000;" class="btTukar" data-jobs="<?php echo $r->jobs ?>" data-region="<?php echo $r->region ?>" data-position="<?php echo $r->Position ?>" data-estimates="<?php echo $r->estimate ?>" data-budget="<?php echo $r->budget ?>" data-notes="<?php echo $r->notes ?>" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>" data-datefrom="<?php echo $r->datefrom ?>" data-dateto="<?php echo $r->dateto ?>" data-ilustrasi="<?php echo $r->ilustrasi ?>" data-ktp="<?php echo $r->ktp ?>" data-bukti="<?php echo $r->bukti ?>" href="javascript:void(0)">
                              View Detail
                            </a>
                          </li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Update?d=<?php echo $r->userID ?>">Add Notes</a></li> -->
                          <!-- <li><a href="#" onclick="confirmation('<?php echo $r->userID ?>', '<?php echo $r->Position ?>')">Delete</a></li> -->
                          <li><a href="javascript:void(0)" data-id="<?php echo $r->userID ?>" data-notes="<?php echo $r->notes ?>" class="btNotes">Add Notes</a></li>
                          <li><a href="#" class="btnDelete1" data-index="<?php echo $i ?>" data-id="<?php echo $r->userID ?>" data-so="<?php echo $r->Position ?>">Delete</a></li>

                        </ul>
                      </div>
                    </td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>
          <div class="tab-pane" id="client">
            <br />
            <table id="clientTable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th width="20%">Nama Client</th>
                  <th width="20%" data-breakpoints="xs sm">Email</th>
                  <th width="20%" data-breakpoints="xs sm">Address</th>
                  <th width="20%" data-breakpoints="xs sm">Date</th>
                  <th width="20%">Status</th>
                  <th width="100px" data-breakpoints="xs sm">Operasi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($clients as $r) {
                ?>
                  <tr data-index="<?php echo $i ?>">
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo $r->Email ?></td>
                    <td><?php echo $r->Address ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime($r->last_update)) ?></td>
                    <td><?php echo $r->status ?></td>
                    <td>
                      <div class="btn-group">
                        <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                          <b>Action</b> <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu" role="menu" style="transform: translateX(-85px);">
                          <!-- <li><a href="javascript:void(0)" class="btKomisi" data-id="<?php echo $r->userID ?>">Update Status</a></li> -->
                          <li><a href="javascript:void(0)" class="btKomisi" data-index="<?php echo $i ?>" data-position="<?php echo $r->Position ?>" data-status="<?php echo $r->status ?>" data-id="<?php echo $r->userID ?>" data-email="<?php echo $r->Email ?>"  data-phone="<?php echo $r->Phone ?>" data-gender="<?php echo $r->Sex ?>" data-id="<?php echo $r->userID ?>" data-nama="<?php echo $r->employee_name ?>" >Update Status</a></li>
                          <li>
                            <a style="color: #C40000;" class="btTukar"  data-notes="<?php echo $r->notes ?>" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>" href="javascript:void(0)">
                              View Detail
                            </a>
                          </li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Update?d=<?php echo $r->userID ?>">Add Notes</a></li> -->
                          <!-- <li><a href="#" onclick="confirmation('<?php echo $r->userID ?>', '<?php echo $r->Position ?>')">Delete</a></li> -->
                          <li><a href="javascript:void(0)" data-id="<?php echo $r->userID ?>" data-notes="<?php echo $r->notes ?>" class="btNotes">Add Notes</a></li>
                          <li><a href="#" class="btnDelete2" data-index="<?php echo $i ?>" data-id="<?php echo $r->userID ?>" data-so="<?php echo $r->Position ?>">Delete</a></li>
                        </ul>
                      </div>
                    </td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>
          <div class="tab-pane" id="partner">
            <br />
            <table id="partnerTable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th width="20%">Nama Partner</th>
                  <th width="20%" data-breakpoints="xs sm">Email</th>
                  <th width="20%" data-breakpoints="xs sm">Address</th>
                  <th width="20%" data-breakpoints="xs sm">Date</th>
                  <th width="20%">Status</th>
                  <th width="100px" data-breakpoints="xs sm">Operasi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($partners as $r) {
                ?>
                  <tr data-index="<?php echo $i ?>">
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo $r->Email ?></td>
                    <td><?php echo $r->Address ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime($r->last_update)) ?></td>
                    <td><?php echo $r->status ?></td>
                    <td>
                      <div class="btn-group">
                        <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                          <b>Action</b> <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu" role="menu" style="transform: translateX(-85px);">
                          <!-- <li><a href="javascript:void(0)" class="btKomisi" data-id="<?php echo $r->userID ?>">Update Status</a></li> -->
                          <li><a href="javascript:void(0)" class="btKomisi" data-index="<?php echo $i ?>" data-position="<?php echo $r->Position ?>" data-status="<?php echo $r->status ?>" data-id="<?php echo $r->userID ?>" data-email="<?php echo $r->Email ?>"  data-phone="<?php echo $r->Phone ?>" data-gender="<?php echo $r->Sex ?>" data-id="<?php echo $r->userID ?>" data-nama="<?php echo $r->employee_name ?>" >Update Status</a></li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Chg_pass?d=<?php echo $r->userID ?>">View Detail</a></li> -->
                          <li>
                            <a style="color: #C40000;" class="btTukar"  data-notes="<?php echo $r->notes ?>" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-nama="<?php echo $r->employee_name ?>" data-ilustrasi="<?php echo $r->ilustrasi ?>" data-ktp="<?php echo $r->ktp ?>" data-bukti="<?php echo $r->bukti ?>" href="javascript:void(0)">
                              View Detail
                            </a>
                          </li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Update?d=<?php echo $r->userID ?>">Add Notes</a></li> -->
                          <!-- <li><a href="#" onclick="confirmation('<?php echo $r->userID ?>', '<?php echo $r->Position ?>')">Delete</a></li> -->
                          <li><a href="javascript:void(0)" data-id="<?php echo $r->userID ?>" data-notes="<?php echo $r->notes ?>" class="btNotes">Add Notes</a></li>
                          <li><a href="#" class="btnDelete" data-index="<?php echo $i ?>" data-id="<?php echo $r->userID ?>" data-so="<?php echo $r->Position ?>">Delete</a></li>
                        </ul>
                      </div>
                    </td>
                  </tr>
                <?php
                  $i++;
                }
                ?>
              </tbody>
            </table>
          </div>
          <div class="tab-pane" id="nasabah">
            <br />
            <table id="nasabahTable" class="table table-hover">
              <thead>
                <tr>
                  <th class="text-center" width="8%">#</th>
                  <th width="13%">Nama Nasabah</th>
                  <th width="12%" data-breakpoints="xs sm">Email</th>
                  <!-- <th width="15%" data-breakpoints="xs sm">Address</th> -->
                  <th width="12%" data-breakpoints="xs sm">Date</th>
                  <th width="12%" data-breakpoints="xs">No. Polis</th>
                  <th width="12%" data-breakpoints="xs sm">API</th>
                  <th width="12%" data-breakpoints="xs sm">Approval?</th>
                  <th width="12%" data-breakpoints="xs sm">Status</th>
                  <th width="100px" data-breakpoints="xs sm">Operasi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($nasabah as $r) {
                ?>
                  <tr data-index="<?php echo $i ?>">
                    <td align="center"><?php echo $i ?></td>
                    <td><?php echo $r->employee_name ?></td>
                    <td><?php echo $r->Email ?></td>
                    <!-- <td><?php echo $r->Address ?></td> -->
                    <td><?php echo date("Y-m-d H:i:s", strtotime($r->last_update)) ?></td>
                    <td><?php echo $r->nopolis ?></td>
                    <td class='polis' data-id='<?php echo $r->userID ?>'><?php echo number_format(intval(str_replace(",","",str_replace(".","",$r->api))),0,",",".") ?></td>
                    <td>
                        <?php if ($r->stats == "A") { ?>
                            <span class="badge label-success">Complete</span>
                        <?php } else if ($r->stats == "P") { ?>
                            <span class="badge label-warning">Pending</span>
                        <?php } else if ($r->stats == "N") { ?>
                            <span class="badge label-default">New</span>
                        <?php } else if ($r->stats == "R") { ?>
                            <span class="badge label-danger">Rejected <a href="javascript:void(0)" class="btViewReason" data-reason="<?php echo $r->reason ?>">(View Reason..)</a></span>
                        <?php } ?>
                    </td>
                    <td><?php echo $r->status ?></td>
                    <td>
                      <div class="btn-group">
                        <button type="button" style="background: #E7E7E7;border-radius: 12px" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                          <b>Action</b> <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu" role="menu" style="transform: translateX(-85px);">
                          <!-- <li><a href="javascript:void(0)" class="btKomisi" data-id="<?php echo $r->userID ?>">Update Status</a></li> -->
                          <li><a href="javascript:void(0)" class="btKomisi" data-index="<?php echo $i ?>" data-position="<?php echo $r->Position ?>" data-status="<?php echo $r->status ?>" data-id="<?php echo $r->userID ?>" data-email="<?php echo $r->Email ?>"  data-phone="<?php echo $r->Phone ?>" data-gender="<?php echo $r->Sex ?>" data-id="<?php echo $r->userID ?>" data-nama="<?php echo $r->employee_name ?>" >Update Status</a></li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Chg_pass?d=<?php echo $r->userID ?>">View Detail</a></li> -->
                          <li>
                            <a style="color: #C40000;" class="btTukar" data-spkj="<?php echo $r->nospkj ?>" data-nopolis="<?php echo $r->nopolis ?>" data-premi="<?php echo $r->premi_bulanan ?>" data-produk="<?php echo ucfirst($r->produk) ?>" data-termin="<?php echo $r->termin ?>" data-api="<?php echo $r->api ?>" data-nik="<?php echo $r->nik ?>" data-position="<?php echo $r->Position ?>" data-notes="<?php echo $r->notes ?>" data-address="<?php echo $r->Address ?>" data-phone="<?php echo $r->Phone ?>" data-email="<?php echo $r->Email ?>" data-id="<?php echo $r->userID ?>" data-img="<?php echo $r->Photo ?>" data-ilustrasi="<?php echo $r->ilustrasi ?>" data-ktp="<?php echo $r->ktp ?>" data-bukti="<?php echo $r->bukti ?>" data-nama="<?php echo $r->employee_name ?>" href="javascript:void(0)">
                              View Detail
                            </a>
                          </li>
                          <!-- <li><a href="<?php echo base_url(); ?>User/Update?d=<?php echo $r->userID ?>">Add Notes</a></li> -->
                          <li><a href="javascript:void(0)" data-id="<?php echo $r->userID ?>" data-notes="<?php echo $r->notes ?>" class="btNotes">Add Notes</a></li>
                          <li><a href="#" class="btnDelete" data-index="<?php echo $i ?>" data-id="<?php echo $r->userID ?>" data-so="<?php echo $r->Position ?>">Delete</a></li>
                        </ul>
                      </div>
                    </td>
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