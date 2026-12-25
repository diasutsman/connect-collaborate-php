// Javascript Document

$(document).ready(function(e) {
	$("#btAskAdvisor").click(function(e) {
		$("#advisorDialog").modal("show");
	});

	$("body").on("click", "#btViewReason", function(e) {
		var reason = $(this).attr("data-reason");
		$("#reasonBox").val(reason);
		$("#reasonDialog").modal("show");
	});

	$("body").on("shown.bs.modal", "#advisorDialog", function(e) {
		$("#divFindAdvisor").show();
		$("#divFindReferral").show();
		$("#line").show();
		$("#divContact").html("");
		$("#divContact2").html("");
		$("#txtReferralCode").val("");
	});

	$("body").on("click", "#btSearchReferral", function(e) {
		var referral_code = $("#txtReferralCode").val();
		if (referral_code == "") {
			$("#errorText").html("Referral Code diisi terlebih dahulu !");
		} else {
			$("#errorText").html("");
			$.ajax({
				url: base_url + "Home/find_referral",
				type: "POST",
				dataType: "html",
				data: "referral=" + referral_code,
				success: function(result) {
					console.log(result);
					var json = $.parseJSON(result);
					if (json != null) {
						var html = '<div class="col-md-8" style="padding-left: 0px;">' + 
						            '<div style="border-radius: 15px;border: thin solid #000; padding:4px 20px;width: 100%">' + 
						              '<div class="col-md-9 contact-div" data-id="' + json.userID + '" style="margin:0; padding: 0">' + 
							              '<div class="col-md-4">' + 
							                '<img src="' + base_url + 'uploads/profile/' + json.Photo + '" width="46px" height="46px" style="border-radius: 100%" />' + 
							              '</div>' + 
							              '<div class="col-md-5" style="vertical-align: middle; padding: 10px 0px;">' + 
							                '<p style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;margin:0">' + 
							                  '<span class="value1">' + json.employee_name + '</span>' + 
							                '</p>' + 
							                '<p style="font-family: Montserrat;font-size: 9px;font-weight: 400;line-height: 9.75px;margin:0">' + json.Position + '</p>' + 
							              '</div>' + 
						              '</div>' +
						              '<div class="col-md-3" style="padding: 10px 0px; text-align: right;">' + 
						                '<a href="https://api.whatsapp.com/send?phone=' + json.Phone + '&text=Hello%20' + json.employee_name + '"><img src="' + base_url + 'dist/img/icon_wa.png" width="24px" height="24px" /></a>' + 
						                '&nbsp;&nbsp;&nbsp;' + 
						                '<a href="mailto:' + json.Email + '"><img src="' + base_url + 'dist/img/logos_google-gmail.png" height="18px" /></a>' + 
						              '</div>' + 
						              '<div class="clear"></div>' + 
						            '</div>' +
						          '</div>';
						$("#divContact").html(html);
						$("#divFindAdvisor").hide();
						$("#line").hide();
					} else {
						$("#errorText").html("Referral code tidak ditemukan !");
					}
				},
				error: function(result) {
					console.log(result);
					$("#errorText").html("Gagal menemukan referral code !");
				}
			});
		}
		
	});

	$("body").on("click", "#btFindAdvisor", function(e) {
		$.ajax({
			url: base_url + "Home/find_advisor",
			type: "GET",
			dataType: "html",
			success: function(result) {
				console.log(result);
				var json = $.parseJSON(result);
				if (json != null) {
					var html = '<div class="col-md-12" style="padding-left: 0px;">' + 
					            '<div style="border-radius: 15px;border: thin solid #000; padding:4px 20px;width: 100%">' +
					              '<div class="col-md-9 contact-div" data-id="' + json.userID + '" style="margin:0; padding: 0">' + 
						              '<div class="col-md-4">' + 
						                '<img src="' + base_url + 'uploads/profile/' + json.Photo + '" width="46px" height="46px" style="border-radius: 100%" />' + 
						              '</div>' + 
						              '<div class="col-md-5" style="vertical-align: middle; padding: 10px 0px;">' + 
						                '<p style="font-family: Montserrat;font-size: 12px;font-weight: 700;line-height: 14.63px;margin:0">' + 
						                  '<span class="value1">' + json.employee_name + '</span>' + 
						                '</p>' + 
						                '<p style="font-family: Montserrat;font-size: 9px;font-weight: 400;line-height: 9.75px;margin:0">' + json.Position + '</p>' + 
						              '</div>' + 
					              '</div>' +
					              '<div class="col-md-3" style="padding: 10px 0px; text-align: right;">' + 
					                '<a href="https://api.whatsapp.com/send?phone=' + json.Phone + '&text=Hello%20' + json.employee_name + '"><img src="' + base_url + 'dist/img/icon_wa.png" width="24px" height="24px" /></a>' + 
					                '&nbsp;&nbsp;&nbsp;' + 
					                '<a href="mailto:' + json.Email + '"><img src="' + base_url + 'dist/img/logos_google-gmail.png" height="18px" /></a>' + 
					              '</div>' + 
					              '<div class="clear"></div>' + 
					            '</div>' +
					          '</div>';
					$("#divContact2").html(html);
					$("#divFindReferral").hide();
					$("#line").hide();
				}
			},
			error: function(result) {
				console.log(result);
				alert("Gagal menemukan advisor !");
			}
		});
	});

	$("body").on("click", ".contact-div", function(e) {
		var advisorID = $(this).attr("data-id");
		$.ajax({
			url: base_url + "Home/bind_advisor",
			type: "POST",
			dataType: "html",
			data: "advisorID=" + advisorID,
			success: function(result) {
				console.log(result);
				showFlashMessage("Success, advisor binded to user successfully !", "success");
				$("#advisorDialog").modal("hide");
				window.setTimeout(function() { window.location.reload() }, 3000);
			},
			error: function(result) {
				console.log(result);
				alert("Gagal binding advisor !");
			}
		});
	});

	$("body").on("click", "#btSubmitReq", function(e) {
		var conf = confirm("Apa anda yakin ingin melanjutkan permohonan partnership ?");
		if (conf) {
			$.ajax({
				url: base_url + "Partnership/submit_requests",
				type: "GET",
				dataType: "html",
				success: function(result) {
					console.log(result);
					showFlashMessage("Success, polis review request has been submitted !", "success");
					window.setTimeout(function() { window.location.reload(); }, 3000);
				},
				error: function(result) {
					console.log(result);
					alert("Gagal sending requests !");
				}
			});
		}
	});
})