<div class="modal fade" id="apiDialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document" style="width: min(94vw, 800px); max-width: 800px;">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        <h3>
          <span class="fa fa-question-circle"></span> &nbsp;Detail <span id="nitleSpan"></span>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;">
        <table width="95%" class="table no-border no-margin">
          <tr>
            <td rowspan="20" align="center" width="160px" valign="top">
              <img id="imgPhoto" onerror="this.src=base_url + 'dist/img/default-photo2.png'" width="140px" style="border-radius: 100%" />
            </td>
            <td rowspan="20" width="30px"></td>
          </tr>
          <tr>
            <th width="190px">NAMA</th>
            <td width="15px">:</td>
            <td id="nescSpan"></td>
          </tr>
          <tr>
            <th>EMAIL</th>
            <td>:</td>
            <td id="nescSpan2"></td>
          </tr>
          <tr>
            <th>PHONE</th>
            <td>:</td>
            <td id="nescSpan3"></td>
          </tr>
          <tr>
            <th>ADDRESS</th>
            <td>:</td>
            <td id="nescSpan4"></td>
          </tr>
          <tr>
            <th>NOTES</th>
            <td>:</td>
            <td id="nescSpan5"></td>
          </tr>
          <tr id="nikid">
            <th>NIK:</th>
            <td>:</td>
            <td id="nescSpan8"></td>
          </tr>
          <tr id="nopolisid2">
            <th>NO. POLIS</th>
            <td>:</td>
            <td id="nescSpan9"></td>
          </tr>
          <tr id="spajid2">
            <th>NO. SPAJ</th>
            <td>:</td>
            <td id="nescSpan10"></td>
          </tr>
          <tr>
            <th>API</th>
            <td>:</td>
            <td id="nescSpan11"></td>
          </tr>
          
          <tr>
            <th>ILUSTRASI</th>
            <td>:</td>
            <td id="nescSpan12"></td>
          </tr>
          <tr>
            <th>KTP</th>
            <td>:</td>
            <td id="nescSpan13"></td>
          </tr>
          <tr>
            <th>BUKTI BAYAR</th>
            <td>:</td>
            <td id="nescSpan14"></td>
          </tr>
          <tr>
            <th>NEW API</th>
            <td>:</td>
            <td>
              <input type="text" id="new_api" name="new_api" class="form-control" style="border-radius: 20px;" />
              <div class="error" style="margin-top: 12px; margin-bottom: 10px" id="error_newapi"></div>
            </td>
          </tr>
          <tr>
            <th>NEW ILUSTRASI</th>
            <td>:</td>
            <td>
              <input type="file" id="new_ilustrasi" name="new_ilustrasi" class="form__input" >
            </td>
          </tr>
          <tr>
            <th>NEW KTP</th>
            <td>:</td>
            <td>
              <input type="file" id="new_ktp" name="new_ktp" class="form__input">
            </td>
          </tr>
          <tr>
            <th>NEW BUKTI BAYAR</th>
            <td>:</td>
            <td>
              <input type="file" id="new_bukti" name="new_bukti" class="form__input">
            </td>
          </tr>

          <!-- <tr>
            <td style="font-size:18pt">Jml : <input type="number" id="numQty" name="numQty" style="font-size: 18pt; width: 70px; text-align: center" value="1" /> Pcs</td>
          </tr> -->
        </table>

      </div>
      <div class="modal-footer" style="vertical-align: middle">
        <button type="button" class="icon" id="btCommitUpdate" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Perbaharui API</button>
      </div>
    </div>
  </div>
</div>