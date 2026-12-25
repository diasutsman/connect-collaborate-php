<div class="modal fade" id="tukarDialog" tabindex="-1" aria-modal="true" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        <h3>
          <span class="fa fa-question-circle"></span> &nbsp;Konfirmasi Penukaran Hadiah
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;">
        <table width="95%" class="table no-border no-margin">
          <tr>
            <td rowspan="3" width="130px" valign="top">
              <img id="imgHadiah" height="198px" />
            </td>
            <td valign="top"><span id="titleSpan" style="font-size: 22pt"></span></td>
          </tr>
          <tr>
            <td id="descSpan"></td>
          </tr>
          <tr>
            <td style="font-size:18pt">Jml : <input type="number" id="numQty" name="numQty" style="font-size: 18pt; width: 70px; text-align: center" value="1" /> Pcs</td>
          </tr>
        </table>
        
      </div>
      <div class="modal-footer" style="vertical-align: middle">
        <span class="pull-left" style="font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;line-height: 14.63px">Apakah anda ingin melanjutkan penukaran hadiah ?</span>
        <button type="button" class="icon" id="btCommitTukar" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Lanjutkan Tukar</button>
      </div>
    </div>
  </div>
</div>