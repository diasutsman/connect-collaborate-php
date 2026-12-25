// Javascript Document

function validate() {
	// Validate answer
	var flag = true;
	var idblog = $("#idblog").val();
	// var reg_num = $("#reg_num").val();
	var name_reg = $("#name_reg").val();
	var datebirth = $("#datebirth").val();
	var idtype = $("input[name='idtype']:checked").val();
	var marriage = $("input[name='marriage']:checked").val();
	var nophone = $("#nophone").val();
	var email = $("#email").val();
	var nomorID = $("#nomorID").val();
    var cellleader = $("#cellleader").val();
	// if (reg_num == "") {
	// 	$("#error_reg").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
	// 	$("#error_reg").show();
	// 	flag = false;
	// } else {
	// 	$("#error_reg").hide();
	// }
	if (name_reg == "") {
		$("#error_name").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_name").show();
		flag = false;
	} else {
		$("#error_name").hide();
	}
	if (datebirth == "") {
		$("#error_date").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_date").show();
		flag = false;
	} else {
		$("#error_date").hide();
	}
	if (idtype == "") {
		$("#error_idtype").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_idtype").show();
		flag = false;
	} else {
		$("#error_idtype").hide();
	}
	if (nomorID == "") {
		$("#error_nomorID").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_nomorID").show();
		flag = false;
	} else {
		$("#error_nomorID").hide();
	}
	if (marriage == "") {
		$("#error_marriage").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_marriage").show();
		flag = false;
	} else {
		$("#error_marriage").hide();
	}
	if (nophone == "") {
		$("#error_nophone").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_nophone").show();
		flag = false;
	} else {
		$("#error_nophone").hide();
	}
	if (email == "") {
		$("#error_email").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
		$("#error_email").show();
		flag = false;
	} else {
		$("#error_email").hide();
	}

	return flag;
}

$(document).ready(function(e) {

	$("body").on("click",".manfaat", function(e) {
		$(".manfaat").removeClass("pressed");
		$(this).addClass("pressed");
	});

	$("body").on("click",".hubungan", function(e) {
		$(".hubungan").removeClass("pressed");
		$(this).addClass("pressed");
	});

	$('#nominal_klaim').on('input', function() {
        // Remove non-numeric characters
        var value = $(this).val().replace(/\D/g, '');
        
        // Add thousand separators
        $(this).val(value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,'));
    });
});