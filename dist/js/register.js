// Javascript Document
var flag = false;
$(document).ready(function(e) {
	$("#form-register").submit(function(e) {

		return flag;
	});

	$("#username").change(function(e) {
		var username = $("#username").val();
		if (username  != "") {
			$.ajax({
				url : base_url + "login/check_username?username=" + username,
				type : "GET",
				dataType : "html",
				success : function(result) {
					console.log(result);
					if (parseInt(result) == 0) {
						flag = true;
						$("#txtusername_warning").html("");
					} else {
						$("#txtusername_warning").html("Username sudah pernah dipakai !");
						flag = false;
					}
				},
				error : function(result) {
					console.log("AJAX Error when registering : " + result);
				}
			});
		} else {
			$("#txtusername_warning").html("");
		}
	});
});