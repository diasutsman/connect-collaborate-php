// Javascript Document

$(document).ready(function(e) {

	$("body").on("click", "#btsubmit", function(e) {
		// Validate answer
		var flag = true;
		var manfaat = $(".manfaat.pressed");
		var no_polis = $("#no_polis").val();
		var nama_perusahaan = $("#nama_perusahaan").val();
		var nama_karyawan = $("#nama_karyawan").val();
		var no_peserta = $("#no_peserta").val();
		var nama_pasien = $("#nama_pasien").val();
		var no_pasien = $("#no_pasien").val();
		var hubungan = $(".hubungan.pressed");
		var nominal_klaim = $("#nominal_klaim").val();
		var ket_diagnosa = $("#ket_diagnosa").val();
		if (manfaat.length <= 0) {
			$("#error_manfaat").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_manfaat").show();
			flag = false;
		} else {
			$("#error_manfaat").hide();
		}
		if (no_polis == "") {
			$("#error_nopolis").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_nopolis").show();
			flag = false;
		} else {
			$("#error_nopolis").hide();
		}
		if (nama_perusahaan == "") {
			$("#error_namacorp").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_namacorp").show();
			flag = false;
		} else {
			$("#error_namacorp").hide();
		}
		if (nama_karyawan == "") {
			$("#error_karyawan").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_karyawan").show();
			flag = false;
		} else {
			$("#error_karyawan").hide();
		}
		if (no_peserta == "") {
			$("#error_peserta").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_peserta").show();
			flag = false;
		} else {
			$("#error_peserta").hide();
		}
		if (nama_pasien == "") {
			$("#error_pasien").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_pasien").show();
			flag = false;
		} else {
			$("#error_pasien").hide();
		}
		if (no_pasien == "") {
			$("#error_nopasien").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_nopasien").show();
			flag = false;
		} else {
			$("#error_nopasien").hide();
		}
		if (hubungan.length <= 0) {
			$("#error_hubungan").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_hubungan").show();
			flag = false;
		} else {
			$("#error_hubungan").hide();
		}
		if (nominal_klaim == "") {
			$("#error_nominal").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_nominal").show();
			flag = false;
		} else {
			$("#error_nominal").hide();
		}
		if (ket_diagnosa == "") {
			$("#error_diagnosa").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			$("#error_diagnosa").show();
			flag = false;
		} else {
			$("#error_diagnosa").hide();
		}

		if (flag) {
			var manfaatList = new Array();
			var hubunganList = new Array();
			for(var i=0;i<manfaat.length;i++) {
				// if ($(goals[i]).prop("checked"))
					manfaatList.push($(manfaat[i]).attr("data-value"));
			}
			for(var i=0;i<hubungan.length;i++) {
				// if ($(rencana[i]).prop("checked"))
					hubunganList.push($(hubungan[i]).attr("data-value"));
			}

			var conf = confirm("Are you sure want to submit this claim form ?");
			if (conf) {
				$.ajax({
					url: base_url + "Klaim/answer",
					type: "POST",
					dataType: "html",
					data: "manfaat=" + encodeURIComponent(manfaatList.join(",")) + "&no_polis=" + encodeURIComponent(no_polis) + "&nama_perusahaan=" + encodeURIComponent(nama_perusahaan) + "&nama_karyawan=" + encodeURIComponent(nama_karyawan) + "&no_peserta=" + encodeURIComponent(no_peserta) + 
						  "&nama_pasien=" + encodeURIComponent(nama_pasien) + "&no_pasien=" + encodeURIComponent(no_pasien) + "&hubungan=" + encodeURIComponent(hubunganList.join(",")) + "&nominal_klaim=" + encodeURIComponent(nominal_klaim) + "&ket_diagnosa=" + encodeURIComponent(ket_diagnosa),
					success: function(result) {
						console.log(result);
						window.location = base_url + "Klaim/success";
					},
					error: function(result) {
						console.log(result);
						alert("Failed to save claim form !");
					}
				})
			}
		}
	});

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