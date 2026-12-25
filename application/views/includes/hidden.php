<!-- Hidden Values -->
<input type="hidden" id="hid_position"  name="hid_position" value="<?php echo $this->session->userdata('position') ?>" />
<input type="hidden" id="hid_agentcode"  name="hid_agentcode" value="<?php echo $this->session->userdata('agent_code') ?>" />
<input type="hidden" id="hid_elapsed"  name="hid_elapsed" value="<?php echo (!isset($autosave)) ? "0" : $autosave->elapsed ?>" />
<input type="hidden" id="hid_limit_time"  name="hid_limit_time" value="<?php echo (!isset($request)) ? "" : $request->limit_time ?>" />
<input type="hidden" id="hid_limit_grace"  name="hid_limit_grace" value="<?php echo (!isset($request)) ? "" : $request->limit_grace ?>" />
<input type="hidden" id="hid_limit_pauli"  name="hid_limit_pauli" value="<?php echo (!isset($request)) ? "" : $request->limit_pauli ?>" />

<input type="hidden" id="hid_limit_grace_text"  name="hid_limit_grace_text" value="<?php echo (!isset($request)) ? "" : $request->graceDuration." ".$request->graceDurationNm ?>" />
<input type="hidden" id="hid_mandatory"  name="hid_mandatory" value="<?php echo (!isset($request)) ? "" : $request->mandatory ?>" />

<input type="hidden" id="hid_response" name="hid_response" value="<?php echo (!isset($autosave)) ? "" : $autosave->responseID ?>" />