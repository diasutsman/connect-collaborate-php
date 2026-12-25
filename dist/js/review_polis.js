// Javascript Document
var allTabs = new Array("tab1", "tab2", "tab3", "tab4", "tab5", "tab6", "tab7");
var curridx = 0;
var currpage = allTabs[curridx];

window.fbAsyncInit = function() {
    FB.init({
      appId: '1823529401473634',
      cookie: true,
      xfbml: true,
      version: 'v19.0'
    });

    FB.AppEvents.logPageView();

  };

  (function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) {
      return;
    }
    js = d.createElement(s);
    js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));

  function checkLoginState() {
    FB.getLoginStatus(function(response) {
      statusChangeCallback(response);
    });
  }

  function showFBLogin() {
    FB.login(function(response) {
      if (response.authResponse) {
        console.log('Welcome!  Fetching your information.... ');
        FB.api('/me', {
          fields: 'name, email, gender, picture.type(large)'
        }, function(response) {
          sendDataLogin(response.id, response.name, response.gender, response.email, (response.picture != null) ? response.picture.data.url : "");
          // alert("Good to see you, " + response.name + ", gender " + response.gender + ". i see your email address is " + response.email);
          console.log(response);
          // document.getElementById("profile").innerHTML = 
        });
      } else {
        console.log('User cancelled login or did not fully authorize.');
      }
    });
  }

  function sendDataLogin(id, name, gender, email, photoUrl) {
  	var token = $("#token").val();
	var type = $("#type").val();

	var life_income = $(".life_income.pressed");
	var life_amt = $("#life_amt").val();
	var life_long = $("#life_long").val();
	var crisis_cover = $(".crisis_cover.pressed");
	var crisis_long = $("#crisis_long").val();
	var money = $("#money").val();
	var insurance_amount = $(".insurance_amount:checked");
	var health = $(".health.pressed");
	var limit_harian = $("#limit_harian").val();
	var coverage = $(".coverage_area:checked");
	var klaim = $(".klaim.pressed");

	var biaya_hidup = $("#biaya_hidup").val();
	var cicilan_rumah = $("#cicilan_rumah").val();
	var cicilan_mobil = $("#cicilan_mobil").val();
	var cicilan_gadget = $("#cicilan_gadget").val();
	var cicilan_lainnya = $("#cicilan_lainnya").val();

	var biaya_anak = $("#biaya_anak").val();
	var biaya_ortu = $("#biaya_ortu").val();
	var biaya_lainnya = $("#biaya_lainnya").val();
	var dana_darurat = $("#dana_darurat").val();

	var lifeList = new Array();
	var crisisList = new Array();
	var insuranceList = new Array();
	var healthList = new Array();
	var coverageList = new Array();
	var klaimList = new Array();
	for(var i=0;i<life_income.length;i++) {
		// if ($(goals[i]).prop("checked"))
			lifeList.push($(life_income[i]).attr("data-value"));
	}
	for(var i=0;i<crisis_cover.length;i++) {
		// if ($(saving[i]).prop("checked"))
			crisisList.push($(crisis_cover[i]).attr("data-value"));
	}
	for(var i=0;i<insurance_amount.length;i++) {
		// if ($(dana[i]).prop("checked"))
			insuranceList.push($(insurance_amount[i]).val());
	}
	for(var i=0;i<health.length;i++) {
		// if ($(pensiun[i]).prop("checked"))
			healthList.push($(health[i]).attr("data-value"));
	}
	for(var i=0;i<coverage.length;i++) {
		// if ($(spending[i]).prop("checked"))
			coverageList.push($(coverage[i]).val());
	}
	for(var i=0;i<klaim.length;i++) {
		// if ($(amount[i]).prop("checked"))
			klaimList.push($(klaim[i]).attr("data-value"));
	}
    $.ajax({
      url: base_url + "Login/fbcallback",
      type: "POST",
      dataType: "html",
      data: "id=" + id + "&name=" + name + "&gender=" + gender + "&email=" + email + "&photo=" + encodeURIComponent(photoUrl) + "&ref=" + token + "&type=" + type + 
      		"&life_income=" + encodeURIComponent(lifeList.join(",")) + "&life_amt=" + encodeURIComponent(life_amt) + "&life_long=" + encodeURIComponent(life_long) + "&crisis_cover=" + encodeURIComponent(crisisList.join(",")) + "&crisis_long=" + encodeURIComponent(crisis_long) + "&money=" + encodeURIComponent(money) + "&insurance_amount=" + encodeURIComponent(insuranceList.join(",")) + "&health=" + encodeURIComponent(healthList.join(",")) + 
			"&limit_harian=" + encodeURIComponent(limit_harian) + "&coverage=" + encodeURIComponent(coverageList.join(",")) + "&klaim=" + encodeURIComponent(klaimList.join(",")) + 
			"&biaya_hidup=" + encodeURIComponent(biaya_hidup) + "&cicilan_rumah=" + encodeURIComponent(cicilan_rumah) + "&cicilan_mobil=" + encodeURIComponent(cicilan_mobil) + 
			"&cicilan_gadget=" + encodeURIComponent(cicilan_gadget) + "&cicilan_lainnya=" + encodeURIComponent(cicilan_lainnya) + "&biaya_anak=" + encodeURIComponent(biaya_anak) + 
			"&biaya_ortu=" + encodeURIComponent(biaya_ortu) + "&biaya_lainnya=" + encodeURIComponent(biaya_lainnya) + "&dana_darurat=" + encodeURIComponent(dana_darurat),
      success: function(result) {
        console.log(result);
        window.location = base_url + "Polis/result?id=" + result;
      },
      error: function(result) {
        console.log(result);
        alert("Error when creating user data !");
      }
    })
  }

$(document).ready(function(e) {

	$("#rowreview").hide();
	$("body").on("click", "#btStart", function(e) {
		$("#rowfront").hide();
		$("#rowreview").show();
	});

	$("body").on("click", "#btGoogle", function(e) {
		var token = $("#token").val();
		var type = $("#type").val();

		var life_income = $(".life_income.pressed");
		var life_amt = $("#life_amt").val();
		var life_long = $("#life_long").val();
		var crisis_cover = $(".crisis_cover.pressed");
		var crisis_long = $("#crisis_long").val();
		var money = $("#money").val();
		var insurance_amount = $(".insurance_amount:checked");
		var health = $(".health.pressed");
		var limit_harian = $("#limit_harian").val();
		var coverage = $(".coverage_area:checked");
		var klaim = $(".klaim.pressed");

		var biaya_hidup = $("#biaya_hidup").val();
		var cicilan_rumah = $("#cicilan_rumah").val();
		var cicilan_mobil = $("#cicilan_mobil").val();
		var cicilan_gadget = $("#cicilan_gadget").val();
		var cicilan_lainnya = $("#cicilan_lainnya").val();

		var biaya_anak = $("#biaya_anak").val();
		var biaya_ortu = $("#biaya_ortu").val();
		var biaya_lainnya = $("#biaya_lainnya").val();
		var dana_darurat = $("#dana_darurat").val();

		var lifeList = new Array();
		var crisisList = new Array();
		var insuranceList = new Array();
		var healthList = new Array();
		var coverageList = new Array();
		var klaimList = new Array();
		for(var i=0;i<life_income.length;i++) {
			// if ($(goals[i]).prop("checked"))
				lifeList.push($(life_income[i]).attr("data-value"));
		}
		for(var i=0;i<crisis_cover.length;i++) {
			// if ($(saving[i]).prop("checked"))
				crisisList.push($(crisis_cover[i]).attr("data-value"));
		}
		for(var i=0;i<insurance_amount.length;i++) {
			// if ($(dana[i]).prop("checked"))
				insuranceList.push($(insurance_amount[i]).val());
		}
		for(var i=0;i<health.length;i++) {
			// if ($(pensiun[i]).prop("checked"))
				healthList.push($(health[i]).attr("data-value"));
		}
		for(var i=0;i<coverage.length;i++) {
			// if ($(spending[i]).prop("checked"))
				coverageList.push($(coverage[i]).val());
		}
		for(var i=0;i<klaim.length;i++) {
			// if ($(amount[i]).prop("checked"))
				klaimList.push($(klaim[i]).attr("data-value"));
		}

		$.ajax({
	      url: base_url + "login/prelogin",
	      type: "POST",
	      dataType: "html",
	      data: "ref=" + token + "&type=" + type + "&life_income=" + encodeURIComponent(lifeList.join(",")) + "&life_amt=" + encodeURIComponent(life_amt) + "&life_long=" + encodeURIComponent(life_long) + "&crisis_long=" + encodeURIComponent(crisis_long) + "&crisis_cover=" + encodeURIComponent(crisisList.join(",")) + 
				"&money=" + encodeURIComponent(money) + "&insurance_amount=" + encodeURIComponent(insuranceList.join(",")) + "&health=" + encodeURIComponent(healthList.join(",")) + 
				"&limit_harian=" + encodeURIComponent(limit_harian) + "&coverage=" + encodeURIComponent(coverageList.join(",")) + "&klaim=" + encodeURIComponent(klaimList.join(",")) + 
				"&biaya_hidup=" + encodeURIComponent(biaya_hidup) + "&cicilan_rumah=" + encodeURIComponent(cicilan_rumah) + "&cicilan_mobil=" + encodeURIComponent(cicilan_mobil) + 
				"&cicilan_gadget=" + encodeURIComponent(cicilan_gadget) + "&cicilan_lainnya=" + encodeURIComponent(cicilan_lainnya) + "&biaya_anak=" + encodeURIComponent(biaya_anak) + 
				"&biaya_ortu=" + encodeURIComponent(biaya_ortu) + "&biaya_lainnya=" + encodeURIComponent(biaya_lainnya) + "&dana_darurat=" + encodeURIComponent(dana_darurat),
	      success: function(result) {
	        console.log(result);
	        window.location = base_url + "login/glogin";
	      },
	      error: function(result) {
	        console.log(result);
	        alert("Error when google login !");
	      }
	    })
	});

	$("body").on("click", "#btnSubmit", function(e) {
		// Validate answer
		var flag = true;
		if (curridx == 5) {
			var biaya_anak = $("#biaya_anak").val();
			var biaya_ortu = $("#biaya_ortu").val();
			var biaya_lainnya = $("#biaya_lainnya").val();
			var dana_darurat = $("#dana_darurat").val();

			if (biaya_anak == "") {
				$("#error_biaya_anak").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_biaya_anak").show();
				flag = false;
			} else {
				$("#error_biaya_anak").hide();
			}
			if (biaya_ortu == "") {
				$("#error_biaya_ortu").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_biaya_ortu").show();
				flag = false;
			} else {
				$("#error_biaya_ortu").hide();
			}
			if (biaya_lainnya == "") {
				$("#error_biaya_lainnya").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_biaya_lainnya").show();
				flag = false;
			} else {
				$("#error_biaya_lainnya").hide();
			}
			if (dana_darurat == "") {
				$("#error_dana_darurat").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_dana_darurat").show();
				flag = false;
			} else {
				$("#error_dana_darurat").hide();
			}
		} 

		if (flag) {
			var conf = confirm("Are you sure want to submit this review ?");
			if (conf) {
				$("#loginDialog").modal("show");
			}
		}
	});

	$("body").on("click", "#btnNext1,#btnNext2,#btnNext3,#btnNext4,#btnNext5", function(e) {
		var flag = true;
		var flagEnd = false;
		if (curridx == 0) {
			var life_income = $(".life_income.pressed");
			if (life_income.length <= 0) {
				$("#error_life").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_life").show();
				flag = false;
			} else {
				$("#error_life").hide();
			}

			var lifeList = new Array();
			for(var i=0;i<life_income.length;i++) {
				lifeList.push($(life_income[i]).attr("data-value"));
			}

			if (lifeList.join(",") == "0")
				flagEnd = true;
		} 
		else if (curridx == 1) {
			var crisis_cover = $(".crisis_cover.pressed");
			var money = $("#money").val();
			var insurance_amount = $(".insurance_amount:checked");
			var life_amt = $("#life_amt").val();
			var life_long = $("#life_long").val();
			var crisis_long = $("#crisis_long").val();

			if (crisis_cover.length <= 0) {
				$("#error_crisis").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_crisis").show();
				flag = false;
			} else {
				$("#error_crisis").hide();
			}
			var crisisList = new Array();
			for(var i=0;i<crisis_cover.length;i++) {
				crisisList.push($(crisis_cover[i]).attr("data-value"));
			}
			if (crisisList.join(",") == "1" && (money == "" || parseFloat(money) < 0)) {
				$("#error_money").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_money").show();
				flag = false;
			} else {
				$("#error_money").hide();
			}

			if (crisisList.join(",") == "1" && (crisis_long == "" || parseFloat(crisis_long) < 0)) {
				$("#error_crisis_long").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_crisis_long").show();
				flag = false;
			} else {
				$("#error_crisis_long").hide();
			}
			// if (insurance_amount.length <= 0) {
			// 	$("#error_insurance").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
			// 	$("#error_insurance").show();
			// 	flag = false;
			// } else {
			// 	$("#error_insurance").hide();
			// }
		}
		else if (curridx == 2) {
			var health = $(".health.pressed");
			var limit_harian = $("#limit_harian").val();
			var coverage = $(".coverage_area:checked");
			var klaim = $(".klaim.pressed");
			if (health.length <= 0) {
				$("#error_health").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_health").show();
				flag = false;
			} else {
				$("#error_health").hide();
			}
			if (limit_harian == "" || parseFloat(limit_harian) < 0) {
				$("#error_limit").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_limit").show();
				flag = false;
			} else {
				$("#error_limit").hide();
			}
			if (coverage.length <= 0) {
				$("#error_coverage").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_coverage").show();
				flag = false;
			} else {
				$("#error_coverage").hide();
			}
			if (klaim.length <= 0) {
				$("#error_klaim").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_klaim").show();
				flag = false;
			} else {
				$("#error_klaim").hide();
			}
		} 
		else if (curridx == 3) {
			var biaya_hidup = $("#biaya_hidup").val();

			if (biaya_hidup == "") {
				$("#error_biaya").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_biaya").show();
				flag = false;
			} else {
				$("#error_biaya").hide();
			}
		} 
		else if (curridx == 4) {
			var cicilan_rumah = $("#cicilan_rumah").val();
			var cicilan_mobil = $("#cicilan_mobil").val();
			var cicilan_gadget = $("#cicilan_gadget").val();
			var cicilan_lainnya = $("#cicilan_lainnya").val();

			if (cicilan_rumah == "") {
				$("#error_cicilan_rumah").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_cicilan_rumah").show();
				flag = false;
			} else {
				$("#error_cicilan_rumah").hide();
			}
			if (cicilan_mobil == "") {
				$("#error_cicilan_mobil").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_cicilan_mobil").show();
				flag = false;
			} else {
				$("#error_cicilan_mobil").hide();
			}
			if (cicilan_gadget == "") {
				$("#error_cicilan_gadget").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_cicilan_gadget").show();
				flag = false;
			} else {
				$("#error_cicilan_gadget").hide();
			}
			if (cicilan_lainnya == "") {
				$("#error_cicilan_lainnya").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_cicilan_lainnya").show();
				flag = false;
			} else {
				$("#error_cicilan_lainnya").hide();
			}
		} 

		if (flag) {
			$("#" + allTabs[curridx]).hide();
			if (curridx == 0 && flagEnd)
				curridx = 6;
			else
				curridx++;
			$("#" + allTabs[curridx]).show();
		}
	});

	$("body").on("click", ".btn-back", function(e) {
		curridx--;
		$("#" + allTabs[curridx]).tab("show");
		if (curridx > 0) 
			$("#btback").show();
		else {
			$("#rowfront").show();
			$("#rowreview").hide();
		}
	});

	$("body").on("click",".life_income", function(e) {
		$(".life_income").removeClass("pressed");
		$(this).addClass("pressed");

		var life_income = $(".life_income.pressed");
		var lifeList = new Array();
		for(var i=0;i<life_income.length;i++) {
			lifeList.push($(life_income[i]).attr("data-value"));
		}
		if (lifeList.join(",") == "1") {
			$(".life_amt_div").show();
		} else {
			$(".life_amt_div").hide();
		}
	});

	$("body").on("click",".crisis_cover", function(e) {
		$(".crisis_cover").removeClass("pressed");
		$(this).addClass("pressed");

		var crisis_cover = $(".crisis_cover.pressed");
		var crisisList = new Array();
		for(var i=0;i<crisis_cover.length;i++) {
			crisisList.push($(crisis_cover[i]).attr("data-value"));
		}
		if (crisisList.join(",") == "1") {
			$(".money_div").show();
		} else {
			$(".money_div").hide();
		}
	});

	$("body").on("click",".health", function(e) {
		$(".health").removeClass("pressed");
		$(this).addClass("pressed");

		var health = $(".health.pressed");
		var healthList = new Array();
		for(var i=0;i<health.length;i++) {
			healthList.push($(health[i]).attr("data-value"));
		}
		if (healthList.join(",") == "1") {
			$(".limit_harian_div").show();
		} else {
			$(".limit_harian_div").hide();
		}
	});

	$("body").on("click",".klaim", function(e) {
		$(".klaim").removeClass("pressed");
		$(this).addClass("pressed");
	});

	$('#money,#limit_harian,#biaya_hidup,#life_amt,#life_long,#crisis_long,#cicilan_rumah,#cicilan_mobil,#cicilan_gadget,#cicilan_lainnya,#biaya_anak,#biaya_ortu,#biaya_lainnya,#dana_darurat').on('input', function() {
        // Remove non-numeric characters
        var value = $(this).val().replace(/\D/g, '');
        
        // Add thousand separators
        $(this).val(value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,'));
    });
})