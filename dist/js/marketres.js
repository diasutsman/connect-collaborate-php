// Javascript Document
var allTabs = new Array("tab1", "tab2", "tab3", "tab4", "tab5", "tab6");
var curridx = 0;
var currpage = allTabs[curridx];

$(document).ready(function (e) {

    const $modal = $('#photoUploadModal');
    const $photoInput = $('#photoInput');
    const $previewImage = $('#previewImage');
    const $uploadBtn = $('#uploadBtn');
    const $uploadArea = $('#uploadfile');
    $uploadBtn.on('click', function() {
        $photoInput.click();
    });

    $photoInput.on('change', function(event) {
        handleFiles(event.target.files);
    });

    $uploadArea.on('dragover', function(event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).addClass('dragging');
    });

    $uploadArea.on('dragleave', function(event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).removeClass('dragging');
    });

    $uploadArea.on('drop', function(event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).removeClass('dragging');
        const files = event.originalEvent.dataTransfer.files;
        $photoInput[0].files = files;
        handleFiles(files);
    });

    function handleFiles(files) {
        if (files.length > 0) {
            const file = files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                $previewImage.attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        } else {
            $previewImage.hide().attr('src', '');
        }
    }

    // $('#uploadForm').on('submit', function(event) {
    //     event.preventDefault();
    //     if ($photoInput[0].files.length > 0) {
    //         const formData = new FormData();
    //         formData.append("photo", $photoInput[0].files[0]);

    //         // Here you can handle the form submission, e.g., using fetch or AJAX to send the file to the server
    //         // Example:
    //         // $.ajax({
    //         //     url: '/upload',
    //         //     type: 'POST',
    //         //     data: formData,
    //         //     processData: false,
    //         //     contentType: false,
    //         //     success: function(data) {
    //         //         console.log(data);
    //         //         $modal.hide();
    //         //     },
    //         //     error: function(error) {
    //         //         console.error('Error:', error);
    //         //     }
    //         // });

    //         console.log("Photo uploaded!");
    //         $modal.modal("hide");
    //     } else {
    //         alert("Please select a photo to upload.");
    //     }
    // });

	$('#txttanggungan').on('input', function() {
        // Remove non-numeric characters
        var value = $(this).val().replace(/\D/g, '');
        
        // Add thousand separators
        $(this).val(value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'));
    });

    $("body").on("click", ".btDetail", function(e) {
    	$("#protectDialog").modal("show");
    });

    $("body").on("click", ".btDetailRS", function(e) {
    	$("#protectDialogRS").modal("show");
    });

    $("body").on("click", ".btDetailJiwa", function(e) {
    	$("#protectDialogJiwa").modal("show");
    });

    $("#goals_lainnya").prop("disabled", true);
    $(".btDetail").hide();
    $(".btDetailRS").hide();
    $(".btDetailJiwa").hide();

	$("body").on("click", "#btnext", function(e) {
		// Validate answer
		var flag = true;
		if (curridx == 0) {
			var name = $("#txtname").val();
			var gender = $("#radio_male").prop("checked") ? "M" : ($("#radio_female").prop("checked") ? "F" : "");
			var email = $("#txtemail").val();
			var address = $("#txtaddress").val();
			var phone = $("#txtphone").val();
			var dob = $("#txtdob").val();
			var tanggungan = $("#txttanggungan").val();
			var tanggungan2 = $("#txttanggungan2").val();

			if (name == "") {
				$("#error_name").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_name").show();
				flag = false;
			} else {
				$("#error_name").hide();
			}

			if (gender == "") {
				$("#error_gender").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_gender").show();
				flag = false;
			} else {
				$("#error_gender").hide();
			}

			if (email == "") {
				$("#error_email").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_email").show();
				flag = false;
			} else {
				$("#error_email").hide();
			}

			if (address == "") {
				$("#error_address").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_address").show();
				flag = false;
			} else {
				$("#error_address").hide();
			}

			if (phone == "") {
				$("#error_phone").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_phone").show();
				flag = false;
			} else {
				$("#error_phone").hide();
			}

			if (dob == "") {
				$("#error_dob").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_dob").show();
				flag = false;
			} else {
				$("#error_dob").hide();
			}

			if (tanggungan == "") {
				$("#error_tanggungan").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_tanggungan").show();
				flag = false;
			} else {
				$("#error_tanggungan").hide();
			}

			if (tanggungan2 == "") {
				$("#error_tanggungan2").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_tanggungan2").show();
				flag = false;
			} else {
				$("#error_tanggungan2").hide();
			}
		} 
		else if (curridx == 1) {
			var goals = $(".goals:checked");
			if (goals.length <= 0) {
				$("#error_goals").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_goals").show();
				flag = false;
			} else {
				$("#error_goals").hide();
			}
		} else if (curridx == 2) {
			var saving = $(".saving:checked");
			var dana = $(".dana:checked");
			var pensiun = $(".pensiun:checked");
			if (saving.length <= 0) {
				$("#error_saving").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_saving").show();
				flag = false;
			} else {
				$("#error_saving").hide();
			}
			if (dana.length <= 0) {
				$("#error_dana").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_dana").show();
				flag = false;
			} else {
				$("#error_dana").hide();
			}
			if (pensiun.length <= 0) {
				$("#error_pensiun").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_pensiun").show();
				flag = false;
			} else {
				$("#error_pensiun").hide();
			}

		} else if (curridx == 3) {
			var spending = $(".spending:checked");
			var amount = $(".amount:checked");
			if (spending.length <= 0) {
				$("#error_spending").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_spending").show();
				flag = false;
			} else {
				$("#error_spending").hide();
			}
			if (amount.length <= 0) {
				$("#error_amount").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_amount").show();
				flag = false;
			} else {
				$("#error_amount").hide();
			}
			

		} else if (curridx == 4) {
			var budget = $(".budget:checked");
			var proteksi = $(".proteksi:checked");
			if (proteksi.length <= 0) {
				$("#error_proteksi").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_proteksi").show();
				flag = false;
			} else {
				$("#error_proteksi").hide();
			}
			if (!$("#no-protection").prop("checked") && budget.length <= 0) {
				$("#error_budget").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_budget").show();
				flag = false;
			} else {
				$("#error_budget").hide();
			}

		} 

		if (flag) {
			$("#" + allTabs[curridx]).addClass("pass");
			curridx++;
			$("#" + allTabs[curridx]).tab("show");

			if (curridx > 0)
				$("#btback").show();
			else
				$("#btback").hide();

			if (curridx == allTabs.length - 1) {
				$("#btsubmit").show();
				$("#btnext").hide();
			}
		}
	});

	$("body").on("click", "#btback", function(e) {
		curridx--;
		$("#" + allTabs[curridx]).tab("show");
		if (curridx > 0) {
			$("#btback").show();
			$("#btnext").show();
			$("#btsubmit").hide();
		}
		else {
			$("#btback").hide();
			$("#btnext").show();
			$("#btsubmit").hide();
		}
	});

	$("#btback").hide();

	$("body").on("click", "#btUpload", function(e) {
		// Validate answer
		var flag = true;
		var photo = $("#photoInput").val();

		if (photo == "") {
			$("#error_photo").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this field has not been filled !");
			$("#error_photo").show();
			flag = false;
		} else {
			$("#error_photo").hide();
		}

		if (flag) {
			var name = $("#txtname").val();
			var gender = $("#radio_male").prop("checked") ? "M" : "F";
			var email = $("#txtemail").val();
			var address = $("#txtaddress").val();
			var phone = $("#txtphone").val();
			var dob = $("#txtdob").val();
			var tanggungan = $("#txttanggungan").val();
			var tanggungan2 = $("#txttanggungan2").val();

			var goals = $(".goals:checked");
			var goals_lainnya = $("#goals_lainnya").val();
			var saving = $(".saving:checked");
			var dana = $(".dana:checked");
			var pensiun = $(".pensiun:checked");
			var spending = $(".spending:checked");
			var amount = $(".amount:checked");
			var budget = $(".budget:checked");
			var proteksi = $(".proteksi:checked");
			var investasi = $(".investasi:checked");
			var rencana = $(".rencana:checked");
			var fund = $(".fund:checked");

			var goalList = new Array();
			var savingList = new Array();
			var danaList = new Array();
			var pensiunList = new Array();
			var spendingList = new Array();
			var amountList = new Array();
			var budgetList = new Array();
			var proteksiList = new Array();
			var investasiList = new Array();
			var rencanaList = new Array();
			var fundList = new Array();
			for(var i=0;i<goals.length;i++) {
				// if ($(goals[i]).prop("checked"))
					goalList.push($(goals[i]).val());
			}
			for(var i=0;i<saving.length;i++) {
				// if ($(saving[i]).prop("checked"))
					savingList.push($(saving[i]).val());
			}
			for(var i=0;i<dana.length;i++) {
				// if ($(dana[i]).prop("checked"))
					danaList.push($(dana[i]).val());
			}
			for(var i=0;i<pensiun.length;i++) {
				// if ($(pensiun[i]).prop("checked"))
					pensiunList.push($(pensiun[i]).val());
			}
			for(var i=0;i<spending.length;i++) {
				// if ($(spending[i]).prop("checked"))
					spendingList.push($(spending[i]).val());
			}
			for(var i=0;i<amount.length;i++) {
				// if ($(amount[i]).prop("checked"))
					amountList.push($(amount[i]).val());
			}
			for(var i=0;i<budget.length;i++) {
				// if ($(budget[i]).prop("checked"))
					budgetList.push($(budget[i]).val());
			}
			for(var i=0;i<proteksi.length;i++) {
				// if ($(proteksi[i]).prop("checked"))
					proteksiList.push($(proteksi[i]).val());
			}
			for(var i=0;i<investasi.length;i++) {
				// if ($(investasi[i]).prop("checked"))
					investasiList.push($(investasi[i]).val());
			}
			for(var i=0;i<rencana.length;i++) {
				// if ($(rencana[i]).prop("checked"))
					rencanaList.push($(rencana[i]).val());
			}
			for(var i=0;i<fund.length;i++) {
				// if ($(rencana[i]).prop("checked"))
					fundList.push($(fund[i]).val());
			}

			var field = $(".field");
			var dataList = new Array();
			for(var i=0;i<field.length;i++) {
				var obj = new Object();
				obj.row = $(field[i]).attr("data-row");
				obj.col = $(field[i]).attr("data-col");
				obj.val = $(field[i]).val();
				dataList.push(obj);
			} 

			var fieldrs = $(".fieldrs");
			var dataListrs = new Array();
			for(var i=0;i<fieldrs.length;i++) {
				var obj = new Object();
				obj.row = $(fieldrs[i]).attr("data-row");
				obj.col = $(fieldrs[i]).attr("data-col");
				obj.val = $(fieldrs[i]).val();
				dataListrs.push(obj);
			} 

			var fieldjiwa = $(".fieldjw");
			var dataListjiwa = new Array();
			for(var i=0;i<fieldjiwa.length;i++) {
				var obj = new Object();
				obj.row = $(fieldjiwa[i]).attr("data-row");
				obj.col = $(fieldjiwa[i]).attr("data-col");
				obj.val = $(fieldjiwa[i]).val();
				dataListjiwa.push(obj);
			} 
			var jsonDetail = JSON.stringify(dataList);
			var jsonDetailRS = JSON.stringify(dataListrs);
			var jsonDetailJiwa = JSON.stringify(dataListjiwa);

			var formData = new FormData();
			formData.append("name",name);
			formData.append("email", email);
			formData.append("gender", gender);
			formData.append("address", address);
			formData.append("phone", phone);
			formData.append("goals", goalList.join(","));
			formData.append("saving", savingList.join(","));
			formData.append("dana", danaList.join(","));
			formData.append("pensiun", pensiunList.join(","));
			formData.append("spending", spendingList.join(","));
			formData.append("amount", amountList.join(","));
			formData.append("budget", budgetList.join(","));
			formData.append("proteksi", proteksiList.join(","));
			formData.append("investasi", investasiList.join(","));
			formData.append("rencana", rencanaList.join(","));
			formData.append("fund", fundList.join(","));
			formData.append("dob", dob);
			formData.append("tanggungan", tanggungan);
			formData.append("tanggungan2", tanggungan2);
			formData.append("goals_lainnya", goals_lainnya);
			formData.append("jsonDetailRS", jsonDetailRS);
			formData.append("jsonDetail", jsonDetail);
			formData.append("jsonDetailJiwa", jsonDetailJiwa);

			if ($photoInput[0].files.length > 0) { 
	            formData.append("photo", $photoInput[0].files[0]);
			}

			var conf = confirm("Are you sure want to submit this questionaire ?");
			if (conf) {
				$.ajax({
					url: base_url + "Productivity/answer_research",
					type: "POST",
					data: formData,
	                processData: false,
	                contentType: false,
					// dataType: "html",
					// data: "name=" + encodeURIComponent(name) + "&email=" + encodeURIComponent(email) + "&address=" + encodeURIComponent(address) + "&phone=" + encodeURIComponent(phone) + "&goals=" + encodeURIComponent(goalList.join(",")) + "&saving=" + encodeURIComponent(savingList.join(",")) + "&dana=" + encodeURIComponent(danaList.join(",")) + "&pensiun=" + encodeURIComponent(pensiunList.join(",")) + "&spending=" + encodeURIComponent(spendingList.join(",")) + 
					// 	  "&amount=" + encodeURIComponent(amountList.join(",")) + "&budget=" + encodeURIComponent(budgetList.join(",")) + "&proteksi=" + encodeURIComponent(proteksiList.join(",")) + "&investasi=" + encodeURIComponent(investasiList.join(",")) + "&rencana=" + encodeURIComponent(rencanaList.join(",")) + "&fund=" + encodeURIComponent(fundList.join(",")) + "&dob=" + dob + "&tanggungan=" + tanggungan + "&tanggungan2=" + tanggungan2 + "&goals_lainnya=" + goals_lainnya + "&jsonDetailRS=" + jsonDetailRS + "&jsonDetail=" + jsonDetail + "&jsonDetailJiwa=" + jsonDetailJiwa,
					success: function(result) {
						console.log(result);
						window.location = base_url + "Productivity/result?id=" + result;
					},
					error: function(result) {
						console.log(result);
						alert("Failed to save market research !");
					}
				})
			}
		}
	});

	$("body").on("click", "#btsubmit", function(e) {
		// Validate answer
		var flag = true;
		var photo = "";
		
		if (curridx == 5) {
			var investasi = $(".investasi:checked");
			var rencana = $(".rencana:checked");
			var fund = $(".fund:checked");
			if (investasi.length <= 0) {
				$("#error_investasi").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_investasi").show();
				flag = false;
			} else {
				$("#error_investasi").hide();
			}
			if (!$("#chkNotInvest").prop("checked") && rencana.length <= 0) {
				$("#error_rencana").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_rencana").show();
				flag = false;
			} else {
				$("#error_rencana").hide();
			}
			if (!$("#chkNotInvest").prop("checked") && fund.length <= 0) {
				$("#error_fund").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_fund").show();
				flag = false;
			} else {
				$("#error_fund").hide();
			}
		} 

		if (flag) {
			$modal.modal("show");
		}
	});

	$("body").on("click",".goals", function(e) {
		var goals = $(".goals:checked");
		if (goals.length > 3) {
			e.preventDefault();
			alert("You can only choose maximum 3 answers !");
		}
	});

	$("body").on("change","#lainnya", function(e) {
		if ($(this).prop("checked")) {
			$("#goals_lainnya").prop("disabled", false);
		} else {
			$("#goals_lainnya").prop("disabled", true);
			$("#goals_lainnya").val("");
		}
	});

	$("body").on("change","#rs", function(e) {
		if ($(this).prop("checked")) {
			$(".btDetailRS").show();
		} else {
			$(".btDetailRS").hide();
		}
	});

	$("body").on("change","#jiwa", function(e) {
		if ($(this).prop("checked")) {
			$(".btDetailJiwa").show();
		} else {
			$(".btDetailJiwa").hide();
		}
	});

	$("body").on("change","#kritis", function(e) {
		if ($(this).prop("checked")) {
			$(".btDetail").show();
		} else {
			$(".btDetail").hide();
		}
	});

	$("body").on("click", "#btSaveProtect", function(e) {
		$("#protectDialog").modal("hide");
	})

	$("body").on("click", "#btSaveProtectRS", function(e) {
		$("#protectDialogRS").modal("hide");
	})

	$("body").on("click", "#btSaveProtectJiwa", function(e) {
		$("#protectDialogJiwa").modal("hide");
	})

	$("body").on("click", "#btResetProtect", function(e) {
		$(".field").val("");
		$("select.field").val("YA");
	});

	$("body").on("click", "#btResetProtectRS", function(e) {
		$(".fieldrs").val("");
		$("select.fieldrs").val("YA");
	});

	$("body").on("click", "#btResetProtectJiwa", function(e) {
		$(".fieldjw").val("");
		$("select.fieldjw").val("YA");
	});

	$("body").on("click",".saving,.dana,.pensiun,.spending,.amount,.budget,.investasi", function(e) {
		var classNm = $(this).prop('class');
		var objs = $("." + classNm + ":checked");
		if (objs.length > 1) {
			e.preventDefault();
			alert("You can only choose 1 answers !");
		}
	});

	$("body").on("change","#no-protection", function(e) {
		if ($(this).prop("checked")) {
			$(".proteksi:not(#no-protection)").prop("disabled",true);
			$(".proteksi:not(#no-protection)").prop("checked",false);
			$(".budget").prop("disabled",true);
			$(".budget").prop("checked",false);
			$(".proteksi").trigger("change");
		} else {
			$(".proteksi:not(#no-protection)").prop("disabled",false);
			$(".budget").prop("disabled",false);
		}
	});

	$("body").on("change","#chkNotInvest", function(e) {
		if ($(this).prop("checked")) {
			$(".rencana").prop("disabled",true);
			$(".rencana").prop("checked",false);
			$(".fund").prop("disabled",true);
			$(".fund").prop("checked",false);
		} else {
			$(".rencana").prop("disabled",false);
			$(".fund").prop("disabled",false);
		}
	});	
});