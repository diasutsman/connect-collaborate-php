<div class="modal fade" id="shareDialog" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-viewdet" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        <h3>
          <span class="fa fa-share-alt"></span> &nbsp;Share Result</span>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;">
        <div class="col-md-12 text-center">
          <div class="row">
            <?php 
            $outputPath = "dist/qr/qr_checkfin_".time().".png";
            $logoPath = "dist/img/logo_red.png";

            $qrgen->print($outputPath, $logoPath, $linkUrl, "250px", "250px");
            ?>
          </div>
          <hr/>
          <p style="margin-top: 16px;">
          <div class="form-group has-feedback col-md-12" style="padding-right: 0; padding-left: 0">
            <input type="textbox" id="txtLink2" readonly class="form-control icon" value="<?php echo $linkUrl ?>" style="padding:18px;text-align:center;border-radius: 15px;border: 1px solid black;font-family: Montserrat;font-size: 12pt;font-weight: 700;line-height: 14.63px;" />
            <img src="<?php echo base_url() ?>dist/img/icon_copy.png" style="width:24px;height:24px;margin:8px;" class="form-control-feedback icon" />
          </div>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>