<div class="modal fade" id="loginDialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        <h3>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;padding-left:40px;padding-right: 40px; padding-bottom: 60px">
        <div class="text-center">
          <div style="font-family: Montserrat;font-size: 20px;font-weight: 700;line-height: 24.38px;">You have to login to view your result</div>
          <div style="margin-top:12px;width:100%;font-family: Montserrat;text-align:center;font-size: 12px;font-weight: 400;line-height: 9.75px;">Choose between the social media accounts</div>
          <div class="col-md-12" style="margin-top: 40px;padding-left: 0px">
            <center>
              <a href="javascript:void(0)" onclick="showFBLogin();" style="margin-right: 21px">
                <img height="40px" class="icon" src="<?php echo base_url() ?>dist/img/logos_facebook.png" />
              </a>
              <b>or</b>
              <a href="javascript:void(0)" id="btGoogle" style="margin-left: 21px">
                <img height="36px" class="icon" src="<?php echo base_url() ?>dist/img/logos_google-gmail.png" />
              </a>
            </center>
        </div>
        
      </div>
    </div>
  </div>
</div>