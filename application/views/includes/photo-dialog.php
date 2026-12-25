<!-- Photo Modal -->
<div class="modal fade" id="photoUploadModal" tabindex="-1" role="dialog">
<!-- <form id="uploadForm"> -->
  <div class="modal-dialog modal-protect" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">
        <h3>
          <span class="fa fa-image"></span> &nbsp;Upload Photo
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </h3>
      </div>
      <div class="modal-body" style="overflow-y:hidden;">
        	<div class="upload-area" id="uploadfile">
                <input type="file" id="photoInput" accept="image/*" style="display: none;">
                <button type="button" id="uploadBtn">Choose a Photo</button>
                <p>or drag it here</p>
            </div>
            <div class="error" style="margin-top: 8px" id="error_photo"></div>
            <br>
            <center>
            <img id="previewImage" src="" alt="Preview" style="display:none; margin-top: 10px; max-width: 100%; height: auto;">
            </center>
        </form>
        
      </div>
      <div class="modal-footer" style="vertical-align: middle">
        <button type="button" class="icon" id="btUpload" style="padding:6px 15px;background:#C40000;font-family: Montserrat;border:none;font-size: 12px;font-weight: 800;color:#fff;line-height: 14.63px;border-radius: 15px">Upload</button>
      </div>
    </div>
  </div>
<!-- </form> -->
</div>