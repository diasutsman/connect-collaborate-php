<div class="modal fade" id="reasonDialog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        
        <h3>
          <span class="fa fa-remove"></span> &nbsp;Add Notes
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;">
      <!-- <form method="POST" action="<?php echo base_url();?>productivity/insertnotes"> -->
        <table width="95%" class="table no-border no-margin">
          <tr>
            <td width="130px" valign="top"><i class="glyphicon glyphicon-comment"></i> &nbsp;<strong>Notes : </strong></td>
            <td>
                <textarea rows="10" class="form-control" id="reasonBox" name="reasonBox" placeholder="Masukkan Catatan.." style="border-radius: 15px" max-length="500"></textarea>
                <input type="hidden" id="hidid" name="hidid" required class="form-control" value="" style="width:80%;margin-top: 10px; padding: 10px;">
            </td>
          </tr>
          <tr>
            <td></td>
            <td><input type="submit" class="form-control btn-start" name="sbmtBttn" id="btadd_notes"></input></td>
          </tr>
        </table>
        <!-- </form> -->
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>