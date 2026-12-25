<div class="modal fade" id="statusDialog" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding-top:0px; padding-bottom:0px;">

                <h3>
                    <span class="fa fa-remove"></span> &nbsp;Update Status Client
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </h3>
            </div>
            <div class="modal-body" style="overflow-y:hidden;">
                <!-- <form method="POST" action="<?php echo base_url(); ?>productivity/updatestatus"> -->
                    <table style="width: 100% !important;" class="table no-border no-margin">
                        <tr>
                            <td valign="top">
                                &nbsp;<p style="font-size: 9px;">Name</p>
                                <p style="font-size: 15px;" id="namastatus"></p>
                            </td>
                            <td valign="top">
                                &nbsp;<p style="font-size: 9px;">Email</p>
                                <p style="font-size: 15px;" id="namastatus1"></p>
                            </td>
                            <td rowspan="3" style="vertical-align: middle; text-align: center;">
                                &nbsp;<p style="font-size: 9px;">Status</p>
                                <select style="width: 80%;margin-top: 10px; padding: 10px;border:none;border-bottom:#000 solid" id="statusid" name="statusid">
                                    <option value="Appointment">Appointment</option>
                                    <option value="Meeting">Meeting</option>
                                    <option value="Closing">Closing</option>
                                </select>
                                <input type="hidden" id="hiddenid" name="hiddenid" required class="form-control" value="" style="width:80%;margin-top: 10px; padding: 10px;">
                                <input type="hidden" id="posid" name="posid" required class="form-control" value="" style="width:80%;margin-top: 10px; padding: 10px;">
                                <input type="hidden" id="hiddenindex" name="hiddenindex" required class="form-control" value="" style="width:80%;margin-top: 10px; padding: 10px;">
                            </td>
                        </tr>
                        <tr>
                            <td valign="top">
                                &nbsp;<p style="font-size: 9px;">Gender</p>
                                <p style="font-size: 15px;" id="namastatus2"></p>
                            </td>
                            <td valign="top">
                                &nbsp;<p style="font-size: 9px;">Phone Number</p>
                                <p style="font-size: 15px;" id="namastatus3"></p>
                            </td>
                        </tr>
                        <tr>
                            
                            <td colspan="3">
                                <!-- <input type="submit" class="form-control btn-start" name="btsave_stats" id="btsave_stats"></input> -->
                                <button type="submit" class="btn-start" style="padding:6px 30px" id="btsave_stats">Submit</button>
                            </td>
                        </tr>
                    </table>
                <!-- </form> -->
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>