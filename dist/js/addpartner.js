// Javascript Docuemnts

function validate() {
	// var kode_agent = $("#kode_agent").val();
	// var nama_agent = $("#nama_agent").val();
	// var tgl_keluar = $("#tgl_keluar").val();
	// var tgl_bergabung = $("#tgl_bergabung").val();
	// var tgl_aaji = $("#tgl_aaji").val();
	showFlashMessage("Success, partner data submitted successfully !", "success");

	var i = 0;
	while(true) {
		if (i >= 6000)
			break;
		i++;
	}
	return true;
}