// Javascript Document
var TALI_UOM = "Tali dengan UOM";
var TALI_PCS = "Tali pcs";
var ACCESSORIES = "Accessories";
var PELAPIS = "Pelapis";
var BIAYA_FIX = "Biaya Fix";
var LEM = "Lem";
var LAIN_LAIN = "Lain - lain";

String.prototype.paddingLeft = function (paddingValue) {
   return String(paddingValue + this).slice(-paddingValue.length);
};

function monthName(x)
{
    var mon = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli",
                "Agustus", "September", "Oktober", "November", "Desember"];
    return mon[x];
}

function formatNumber(biaya) {
	var n = parseFloat(biaya);
	var value = n.toLocaleString(
	  undefined, // use a string like 'en-US' to override browser locale
	  { minimumFractionDigits: 2 }
	);
	return value;
}

function nl2br (str, is_xhtml) {
    if (typeof str === 'undefined' || str === null) {
        return '';
    }
    var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
}

function setProgressMode()
{
    $("#btimport").hide();
    $("#tr_progress").show();
}

function floorNum(number) {
	var rounded = Math.floor(number * 10) / 10;
	return parseFloat(rounded);
}

function htmlentities(str) {
  // Create a map of special characters to their HTML entities
  var entitiesMap = {
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    "\"": "&quot;",
    "'": "&#039;"
  };

  // Replace each special character with its corresponding HTML entity
  return str.replace(/[&<>"']/g, function(match) {
    return entitiesMap[match];
  });
}

function executeCodeFromStr(theInstructions)
{
	try {
		var F=new Function (theInstructions);
		var val = F();
		if (val == null)
			return "";
		else if (isNaN(val)) {
			return(val);
		} else
			return(val);
	} catch (e) {
		return "";
	}
	
}

function executeResultFromStr(theInstructions)
{
	try {
		var F=new Function (theInstructions);
		var val = F();
		if (isNaN(val))
			return 0;
		else
			return(parseFloat(val));
	} catch (e) {
		return 0;
	}
	
}

function showFlashMessage(message, type) {
    // Set message and class based on type
	$('#flash-message').html("<span class='fa fa-exclamation-circle'></span> &nbsp;" + message).removeClass().addClass('alert alert-' + type).show();
	// Hide the message after 3 seconds (3000 milliseconds)
	setTimeout(function() {
	  $('#flash-message').fadeOut('slow');
	}, 3000);
}

function showSnakeMessage(message, type) {
    // Set message and class based on type
	$('#snake-message').html("<span class='fa fa-exclamation-circle'></span> &nbsp;" + message).removeClass().addClass('alert alert-' + type).show();
	// Hide the message after 3 seconds (3000 milliseconds)
	setTimeout(function() {
	  $('#snake-message').fadeOut('slow');
	}, 3000);
}

// Function to display toast message
function showToast(message, duration) {
  var toastContainer = $('#toastContainer');
  toastContainer.text(message);
  toastContainer.addClass('showToast');

  // Hide toast after specified duration
  setTimeout(function(){
    toastContainer.removeClass('showToast');
  }, duration);
}

function formatThousand(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function formatDate(x)
{
    var dt = new Date(x);
    var hours = dt.getHours();
    var minutes = dt.getMinutes();
    var dates = dt.getDate();
    return dates.toString().paddingLeft("00") + " " + monthName(dt.getMonth()) + " " + dt.getFullYear() + " " + hours.toString().paddingLeft("00") + ":" + minutes.toString().paddingLeft("00");
}

function formatDate2(x)
{
    var dt = new Date(x);
    var hours = dt.getHours();
    var minutes = dt.getMinutes();
    var dates = dt.getDate();
    return dates.toString().paddingLeft("00") + " " + monthName(dt.getMonth()) + " " + dt.getFullYear();
}

function formatDateYear2(x)
{
    var dt = new Date(x);
    var dates = dt.getDate();
    return dt.getFullYear() + "-" + (dt.getMonth() + 1).toString().paddingLeft("00") + "-" + dates.toString().paddingLeft("00");
}


function validateNum() {
	$(".num,.format-rupiah").keydown(function(e){
		if ((e.keyCode < 48 || e.keyCode > 57 ) && e.keyCode != 190 && e.keyCode != 189 &&
			 e.keyCode != 8 && e.keyCode != 46 && e.keyCode != 9 &&
			 e.keyCode != 37 && e.keyCode != 38 && 
			 e.keyCode != 39 && e.keyCode != 40 && (e.keyCode < 96 || e.keyCode > 105)) 
		 {
    	 	return false;
    	 }
	});
}

function PathToPoints(svg, path, resolution, onDone) {
  var ctx = {};
  ctx.resolution = resolution;
  ctx.onDone = onDone;
  ctx.points = [];
  ctx.interval = null;
  // Walk up nodes until we find the root svg node
  // var svg = path;
  // while (!(svg instanceof SVGSVGElement)) {
  //   svg = svg.parentElement;
  // }
  // Create a rect, which will be used to trace the path
  var rect = document.createElementNS("http://www.w3.org/2000/svg", "rect");
  ctx.rect = rect;
  svg.appendChild(rect);
  var motion = document.createElementNS("http://www.w3.org/2000/svg", "animateMotion");
  motion.setAttribute("path", path.getAttribute("d"));
  motion.setAttribute("begin", "0");
  motion.setAttribute("dur", "7"); // TODO: set this to some larger value, e.g. 10 seconds?
  motion.setAttribute("repeatCount", "1");
  motion.onbegin = PathToPoints.beginRecording.bind(this, ctx);
  motion.onend = PathToPoints.stopRecording.bind(this, ctx);
  // Add rect
  rect.appendChild(motion);
}
PathToPoints.beginRecording = function(ctx) {
  var m = ctx.rect.getScreenCTM();
  ctx.points.push({x: m.e, y: m.f});
  ctx.interval = setInterval(PathToPoints.recordPosition.bind(this, ctx), 1000*3/ctx.resolution);
}
PathToPoints.stopRecording = function(ctx) {
  clearInterval(ctx.interval);
  // Remove the rect
  ctx.rect.remove();
  ctx.onDone(ctx.points);
}
PathToPoints.recordPosition = function(ctx) {
  var m = ctx.rect.getScreenCTM();
  ctx.points.push({x: m.e, y: m.f});
}

function triggerIframeButton() {
    const iframe = $("#frameQuick");
    const iframeDoc = iframe.contents();

    // Find the button inside the iframe
    const button = iframeDoc.find("#btSubmitAbsence"); // Replace #buttonId with the actual ID or selector of the button

    // Trigger the click event
    if (button.length) {
        button.click();
    } else {
        alert("Button not found!");
    }
}



$(document).ready(function(e){
	// $("body").addClass("sidebar-collapse");
	// alert("x");
	$('#ProductTable').footable();
	$('#ProductTable2').footable();
	$('#ProductTable3').footable();

	// $('input[type=file]').each(function () {
	//   var e = $(this).attr('name','multifile-test[]');
	//   e.wrap('<form class="test-form" action="test/test.php" method="post" enctype="multipart/form-data" target="upload-frame"></form>');
	//   e.before(
	//     $('<button type="button"/>')
	//     .text('Upload')
	//     .on('click',function () {
	//     	alert(e.value);
	//       var u = $('#upload-dialog');
	//       var m = e.data('multifile'); // if(!m) return;
	//       var f = e.files; // if(!f) return;

	//       alert(f.length);
	//       console.log('would upload ' + f.length +' file(s) in a '+ f.size_label +'kb payload', f);
	//       console.log(m);
	//       console.log('>>>>>');
	//       // u.show().dialog({
	//       //   title: 'Upload Inspector',
	//       //   width: 'auto',
	//       //   height: 'auto',
	//       //   closeOnEscape: true,
	//       //   modal: true
	//       // });
	//     })
	//   );
	// });

	$("#txtLink2").click(function (e) {
	    var textToCopy = document.getElementById("txtLink2").value;

	    // Buat textarea tersembunyi
	    var textarea = document.getElementById("txtLink2");

	    // Pilih isi textarea
	    textarea.focus();
	    textarea.select();
	    textarea.setSelectionRange(0, 99999); // iOS

	    try {
	        var successful = document.execCommand('copy');
	        if (successful) {
	            showToast('Share link has been copied to clipboard!', 3000);
	        } else {
	            showToast('Failed to copy the link.', 3000);
	        }
	    } catch (err) {
	        console.error('Copy failed:', err);
	        showToast('Error copying text to clipboard.', 3000);
	    }

	    // Hapus textarea
	    window.getSelection().removeAllRanges();
	});
	
	$("#btSaveQrcode").click(function(e) {
		// $(this).hide();
		triggerIframeButton();
		window.setTimeout(function() {
			$.ajax({
				url: base_url + "home/operate",
				type: "GET",
				dataType: "html",
				success: function(result) {
					console.log(result);
					if (result == "1")
						$("#qr-dialog").modal("hide");
				},
				error: function(result) {
					console.log(result);
					alert("Error when operating !");
				}
			});		  
		}, 3500);
	});

	if ($("#hid_agentcode").val() == "" && ($("#hid_position").val() == "Advisor" || $("#hid_position").val() == "Partner")) {
		$("#reminderDialog").modal("show");
	}

	$("body").on("keydown",".num", function(e){
		if ((e.keyCode < 48 || e.keyCode > 57 ) && e.keyCode != 190 && e.keyCode != 189 &&
			 e.keyCode != 8 && e.keyCode != 46 && e.keyCode != 9 &&
			 e.keyCode != 37 && e.keyCode != 38 && 
			 e.keyCode != 39 && e.keyCode != 40 && (e.keyCode < 96 || e.keyCode > 105)) 
		{
			return false;
		}
	});

	$("body").on("keydown",".choice", function(e){
		if ((e.keyCode < 48 || e.keyCode > 57 ) && e.keyCode != 190 && e.keyCode != 189 &&
			 e.keyCode != 8 && e.keyCode != 46 && e.keyCode != 9 &&
			 e.keyCode != 37 && e.keyCode != 38 &&  e.keyCode != 188 &&
			 e.keyCode != 39 && e.keyCode != 40 && (e.keyCode < 96 || e.keyCode > 105)) 
		{
			return false;
		}
	});

	$("body").on("keydown", ".int", function(e){
		if ((e.keyCode < 48 || e.keyCode > 57 ) &&
			 e.keyCode != 8 && e.keyCode != 46 &&
			 e.keyCode != 37 && e.keyCode != 38 && 
			 e.keyCode != 39 && e.keyCode != 40 && (e.keyCode < 96 || e.keyCode > 105)) 
		 {
    	 	return false;
    	 }
	});

	$("body").on("keydown", ".int-multiple", function(e){
		if ((e.keyCode < 48 || e.keyCode > 57 ) && e.keyCode != 188 && 
			 e.keyCode != 8 && e.keyCode != 46 &&
			 e.keyCode != 37 && e.keyCode != 38 && 
			 e.keyCode != 39 && e.keyCode != 40 && (e.keyCode < 96 || e.keyCode > 105)) 
		 {
    	 	return false;
    	 }
	});

	// $('#html').jstree();

	$(".date").datepicker({
		dateFormat:"yy-mm-dd"
	});

	$(".datechange").datepicker({
		dateFormat:"yy-mm-dd",
		changeMonth: true,
		changeYear: true,
		defaultDate: '1992-01-01'
	});

	$(".chosen").chosen();

	$("#mn-settings").click(function(e) {
		$.ajax({
			url : base_url + "home/get_settings",
			type : "GET",
			dataType : "html",
			success : function(result) {
				console.log(result);
				var json = $.parseJSON(result);
				$("#fee_psg_gelombang").val(json.fee_psg_gelombang);
				$("#min_fee_psg").val(json.min_fee_psg);
				$("#warna_add").val(json.warna_add);
				$("#warna_special").val(json.warna_special);
				$("#pond_pisau").val(json.pond_pisau);
				$("#default_pond").val(json.default_pond);
				$("#default_profit").val(json.default_profit);
				$("#default_ppn").val(json.default_ppn);
				$("#min_roll").val(json.min_roll);
				$("#min_spare").val(json.min_spare);
				$("#spare_polos").val(json.spare_polos);
				$("#pcnt_tolerance").val(json.pcnt_tolerance);
				$("#margin_packing").val(json.margin_packing);
				$("#margin_reject").val(json.margin_reject);
				$("#jarak_jaring").val(json.jarak_jaring);
				$("#tolerance_size").val(json.tolerance_size);
				$("#tolerance_width").val(json.tolerance_width);
				$("#tolerance_min_size").val(json.tolerance_min_size);
				$("#tolerance_min_width").val(json.tolerance_min_width);

				$("#tolerance_size_blok").val(json.tolerance_size_blok);
				$("#tolerance_width_blok").val(json.tolerance_width_blok);
				$("#tolerance_min_size_blok").val(json.tolerance_min_size_blok);
				$("#tolerance_min_width_blok").val(json.tolerance_min_width_blok);

				$("#tolerance_size_polos").val(json.tolerance_size_polos);
				$("#tolerance_width_polos").val(json.tolerance_width_polos);
				$("#tolerance_min_size_polos").val(json.tolerance_min_size_polos);
				$("#tolerance_min_width_polos").val(json.tolerance_min_width_polos);

				$("#tolerance_pjg_pisau").val(json.tolerance_pjg_pisau);
				$("#tolerance_lbr_pisau").val(json.tolerance_lbr_pisau);
				$("#tolerance_tng_pisau").val(json.tolerance_tng_pisau);
				$("#limit_mata_pisau").val(json.limit_mata_pisau);
				$("#default_tali_uom").val(json.default_tali_uom);
				$("#useChild").prop("checked", json.useChild == 1);
				$("#adjust_near").prop("checked", json.adjust_near == 1);
				$("#dp_choice").val(json.dp_choice);
				$("#sourceleads_list").val(json.sourceleads_list);
				$("#biaya_potong_cm").val(json.biaya_potong_cm);
				$("#biaya_rel_cm").val(json.biaya_rel_cm);
				$("#defect_rate").val(json.defect_rate);
				$("#max_roll_width").val(json.max_roll_width);
				$("#so_text").val(json.so_text.replace(/(\n)/gm,"").replace(/<br\s*\/?>/mg,"\n"));
				$("#sq_text").val(json.sq_text.replace(/(\n)/gm,"").replace(/<br\s*\/?>/mg,"\n"));
				$("#sq_text2").val(json.sq_text2.replace(/(\n)/gm,"").replace(/<br\s*\/?>/mg,"\n"));
				$("#last_id").val(json.last_id);
				$("#last_id_sq").val(json.last_id_sq);
				$("#hectic_days").val(json.hectic_days);
				$("#hectic_days_non").val(json.hectic_days_non);
				$("#editor_list").val(json.editor_list);
				$("#setting-dialog").modal("show");
			},
			error : function (result) {
				console.log("AJAX Error when sending data No. HP Whatsapp");
			}
		});
	});
	
	$("#btsave_setting").click(function(e) {
		var fee_psg_gelombang = $("#fee_psg_gelombang").val();
		var min_fee_psg = $("#min_fee_psg").val();
		var warna_add = $("#warna_add").val();
		var warna_special = $("#warna_special").val();
		var pond_pisau = $("#pond_pisau").val();
		var default_pond = $("#default_pond").val();
		var min_roll = $("#min_roll").val();
		var min_spare = $("#min_spare").val();
		var spare_polos = $("#spare_polos").val();
		var default_profit = $("#default_profit").val();
		var default_ppn = $("#default_ppn").val();
		var margin_packing = $("#margin_packing").val();
		var margin_reject = $("#margin_reject").val();
		var pcnt_tolerance = $("#pcnt_tolerance").val();
		var jarak_jaring = $("#jarak_jaring").val();
		var tolerance_size = parseFloat($("#tolerance_size").val());
		var tolerance_width = parseFloat($("#tolerance_width").val());
		var tolerance_min_size = parseFloat($("#tolerance_min_size").val());
		var tolerance_min_width = parseFloat($("#tolerance_min_width").val());

		var tolerance_size_blok = parseFloat($("#tolerance_size_blok").val());
		var tolerance_width_blok = parseFloat($("#tolerance_width_blok").val());
		var tolerance_min_size_blok = parseFloat($("#tolerance_min_size_blok").val());
		var tolerance_min_width_blok = parseFloat($("#tolerance_min_width_blok").val());

		var tolerance_size_polos = parseFloat($("#tolerance_size_polos").val());
		var tolerance_width_polos = parseFloat($("#tolerance_width_polos").val());
		var tolerance_min_size_polos = parseFloat($("#tolerance_min_size_polos").val());
		var tolerance_min_width_polos = parseFloat($("#tolerance_min_width_polos").val());


		var tolerance_pjg_pisau = parseFloat($("#tolerance_pjg_pisau").val());
		var tolerance_lbr_pisau = parseFloat($("#tolerance_lbr_pisau").val());
		var tolerance_tng_pisau = parseFloat($("#tolerance_tng_pisau").val());
		var limit_mata_pisau = parseFloat($("#limit_mata_pisau").val());
		var biaya_potong_cm = $("#biaya_potong_cm").val();
		var biaya_rel_cm = $("#biaya_rel_cm").val();
		var defect_rate = $("#defect_rate").val();
		var default_tali_uom = $("#default_tali_uom").val();
		var useChild = $("#useChild").prop("checked") ? 1 : 0;
		var adjust_near = $("#adjust_near").prop("checked") ? 1 : 0;
		var dp_choice = $("#dp_choice").val();
		var sourceleads_list = $("#sourceleads_list").val();
		var max_roll_width = $("#max_roll_width").val();
		var so_text = $("#so_text").val();
		var sq_text = $("#sq_text").val();
		var sq_text2 = $("#sq_text2").val();
		var last_id = $("#last_id").val();
		var last_id_sq = $("#last_id_sq").val();
		var hectic_days = $("#hectic_days").val();
		var hectic_days_non = $("#hectic_days_non").val();
		var editor_list = $("#editor_list").val();

		if (fee_psg_gelombang == "") {
			$("#error_dialog").html("Biaya pasang gelombang harus diisikan terlebih dahulu!");
		} else if (default_profit == "") {
			$("#error_dialog").html("Default profit harus diisikan terlebih dahulu!");
		} else if (default_ppn == "") {
			$("#error_dialog").html("Default ppn harus diisikan terlebih dahulu!");
		} else if (default_pond == "") {
			$("#error_dialog").html("Default pond harus diisikan terlebih dahulu!");
		} else if (pcnt_tolerance == "") {
			$("#error_dialog").html("Persentase toleransi harus diisikan terlebih dahulu!");
		} else if (spare_polos == "") {
			$("#error_dialog").html("Spare polos harus diisikan terlebih dahulu!");
		} else if (biaya_potong_cm == "") {
			$("#error_dialog").html("Biaya potong per cm harus diisikan terlebih dahulu!");
		} else if (biaya_rel_cm == "") {
			$("#error_dialog").html("Biaya rel per cm harus diisikan terlebih dahulu!");
		} else if (margin_packing == "") {
			$("#error_dialog").html("Margin packing harus diisikan terlebih dahulu!");
		} else if (margin_reject == "") {
			$("#error_dialog").html("Margin reject harus diisikan terlebih dahulu!");
		} else if (jarak_jaring == "") {
			$("#error_dialog").html("Jarak jaring - jaring harus diisikan terlebih dahulu!");
		} else if (tolerance_min_size == "") {
			$("#error_dialog").html("Toleransi min ukuran panjang general harus diisikan terlebih dahulu!");
		} else if (tolerance_min_width == "") {
			$("#error_dialog").html("Toleransi min ukuran lebar general harus diisikan terlebih dahulu!");
		} else if (tolerance_size == "") {
			$("#error_dialog").html("Toleransi max ukuran panjang general harus diisikan terlebih dahulu!");
		} else if (tolerance_width == "") {
			$("#error_dialog").html("Toleransi max ukuran lebar general harus diisikan terlebih dahulu!");
		} 
		else if (tolerance_min_size_blok == "") {
			$("#error_dialog").html("Toleransi min ukuran panjang full blok harus diisikan terlebih dahulu!");
		} else if (tolerance_min_width_blok == "") {
			$("#error_dialog").html("Toleransi min ukuran lebar full blok harus diisikan terlebih dahulu!");
		} else if (tolerance_size_blok == "") {
			$("#error_dialog").html("Toleransi max ukuran panjang full blok harus diisikan terlebih dahulu!");
		} else if (tolerance_width_blok == "") {
			$("#error_dialog").html("Toleransi max ukuran lebar full blok harus diisikan terlebih dahulu!");
		}
		else if ($("#tolerance_min_size_polos").val() == "") {
			$("#error_dialog").html("Toleransi min ukuran panjang polos harus diisikan terlebih dahulu!");
		} else if ($("#tolerance_min_width_polos").val() == "") {
			$("#error_dialog").html("Toleransi min ukuran lebar polos harus diisikan terlebih dahulu!");
		} else if (tolerance_size_polos == "") {
			$("#error_dialog").html("Toleransi max ukuran panjang polos harus diisikan terlebih dahulu!");
		} else if (tolerance_width_polos == "") {
			$("#error_dialog").html("Toleransi max ukuran lebar polos harus diisikan terlebih dahulu!");
		} else if (limit_mata_pisau == "") {
			$("#error_dialog").html("Limit Mata Pisau harus diisikan terlebih dahulu!");
		} else if (defect_rate == "") {
			$("#error_dialog").html("Defect Rate harus diisikan terlebih dahulu!");
		} else if (parseInt(defect_rate) > 100 || parseInt(defect_rate) < 0 ) {
			$("#error_dialog").html("Defect Rate harus diantara 0 - 100!");
		} else if (default_tali_uom == "") {
			$("#error_dialog").html("Default Tali UOM harus diisikan terlebih dahulu!");
		} else if (tolerance_pjg_pisau == "") {
			$("#error_dialog").html("Toleransi panjang product harus diisikan terlebih dahulu!");
		} else if (tolerance_lbr_pisau == "") {
			$("#error_dialog").html("Toleransi lebar product harus diisikan terlebih dahulu!");
		} else if (tolerance_tng_pisau == "") {
			$("#error_dialog").html("Toleransi tinggi product harus diisikan terlebih dahulu!");
		} else if (max_roll_width == "") {
			$("#error_dialog").html("Lebar maksimum kertas roll harus diisikan terlebih dahulu!");
		} else if (dp_choice == "") {
			$("#error_dialog").html("Pilihan DP harus diisikan terlebih dahulu!");
		} else if (sourceleads_list == "") {
			$("#error_dialog").html("Pilihan Source Leads harus diisikan terlebih dahulu!");
		} else if (hectic_days == "") {
			$("#error_dialog").html("Hectic Days (Finishing) harus diisikan terlebih dahulu!");
		} else if (hectic_days_non == "") {
			$("#error_dialog").html("Hectic Days (Non Finishing) harus diisikan terlebih dahulu!");
		} else {
			$.ajax({
				url : base_url + "home/save_settings",
				type : "POST",
				data : "fee_psg_gelombang=" + fee_psg_gelombang + "&min_fee_psg=" + min_fee_psg + "&spare_polos=" + spare_polos + "&limit_mata_pisau=" + limit_mata_pisau + "&margin_packing=" + margin_packing + "&margin_reject=" + margin_reject + "&warna_add=" + warna_add + "&warna_special=" + warna_special + "&pond_pisau=" + pond_pisau + "&default_pond=" + default_pond + "&min_roll=" + min_roll + "&min_spare=" + min_spare + "&default_profit=" + default_profit + "&default_ppn=" + default_ppn + "&pcnt_tolerance=" + pcnt_tolerance + "&biaya_potong_cm=" + biaya_potong_cm + "&biaya_rel_cm=" + biaya_rel_cm + "&tolerance_min_width=" + tolerance_min_width + "&tolerance_min_size=" + tolerance_min_size + "&tolerance_width=" + tolerance_width + "&tolerance_size=" + tolerance_size + 
						"&tolerance_min_width_blok=" + tolerance_min_width_blok + "&tolerance_min_size_blok=" + tolerance_min_size_blok + "&tolerance_width_blok=" + tolerance_width_blok + "&tolerance_size_blok=" + tolerance_size_blok + 
						"&tolerance_min_width_polos=" + tolerance_min_width_polos + "&tolerance_min_size_polos=" + tolerance_min_size_polos + "&tolerance_width_polos=" + tolerance_width_polos + "&tolerance_size_polos=" + tolerance_size_polos + "&tolerance_pjg_pisau=" + tolerance_pjg_pisau + "&tolerance_lbr_pisau=" + tolerance_lbr_pisau + "&tolerance_tng_pisau=" + tolerance_tng_pisau + "&default_tali_uom=" + default_tali_uom + "&useChild=" + useChild + "&max_roll_width=" + max_roll_width + "&so_text=" + encodeURIComponent(so_text) + "&sq_text=" + encodeURIComponent(sq_text) + "&sq_text2=" + encodeURIComponent(sq_text2) + "&defect_rate=" + defect_rate + "&last_id=" + last_id + "&last_id_sq=" + last_id_sq + "&dp_choice=" + dp_choice + "&sourceleads_list=" + sourceleads_list + "&adjust_near=" + adjust_near + "&jarak_jaring=" + jarak_jaring + "&hectic_days=" + hectic_days + "&hectic_days_non=" + hectic_days_non + "&editor_list=" + editor_list,
				dataType : "html",
				success : function(result) {
					alert("Settings has been saved successfully.");
					console.log(result);
					$("#setting-dialog").modal("hide");
				},
				error : function (result) {
					console.log(result);
					alert("AJAX Error when sending configuration data!");
				}
			});
		}
	});
});