<div class="modal fade" id="advisorDialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        <h3>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;padding-left:40px;padding-right: 40px; padding-bottom: 60px">
        <div id="divFindReferral">
          <div style="font-family: Montserrat;font-size: 20px;font-weight: 700;line-height: 24.38px;">Input referral code</div>
          <div style="margin-top:8px;font-family: Montserrat;font-size: 11px;font-weight: 400;line-height: 1.4;width:100%;max-width:100%">Click on the contact elements after search the referral code.</div>
          <div class="col-md-12" style="margin-top: 20px;padding-left: 0px">
            <div class="col-md-8" style="padding-left: 0px;">
              <div class="form-group has-feedback" style="width:100%">
                <input type="textbox" id="txtReferralCode" placeholder="Input Referral Code.." class="form-control icon" value="<?php echo $link_policyrvw ?>" style="padding:18px 40px 18px 15px;text-align:center;border-radius: 15px;border: 1px solid black;font-family: Montserrat;font-size: 14px;font-weight: 700;line-height: 14.63px;" />
                <div id="errorText" style="color:red;font-size: 12px;"></div>
              </div>
            </div>
            <div class="col-md-4" style="padding-left: 0px">
              <button type="button" id="btSearchReferral" class="btn-start">Find</button>
            </div>
          </div>
          <div class="clear"></div>
          <div id="divContact">
          </div>
          <div class="clear"></div>
        </div>
        <div class="d_none">
          <hr id="line" style="border-color: #000" />
          <div id="divFindAdvisor">
            <div style="font-family: Montserrat;font-size: 20px;font-weight: 700;line-height: 24.38px;">Find me an advisor</div>
            <div style="margin-top:8px;font-family: Montserrat;font-size: 11px;font-weight: 400;line-height: 1.4;width:100%;max-width:100%">Click on the contact elements after search the referral code.</div>
            <div class="col-md-12" style="margin-top: 20px;padding-left: 0px">
              <div id="divContact2" class="col-md-8" style="padding:0">
              </div>
              <div class="col-md-4" style="padding-left: 0px">
                <button type="button" id="btFindAdvisor" class="btn-start">Find</button>
              </div>
            </div>
          </div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
  </div>
</div>