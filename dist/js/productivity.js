// Javascript
var allTabs = new Array("tab1", "tab2", "tab3", "tab4", "tab5", "tab6");
var curridx = 0;
var currpage = allTabs[curridx];

var table;
var table1;
var table2;
var table3;
var userID;
$(function () {

	$('#histTable,#apvTable,#pdgTable,#rjcTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": false,
		"lengthChange": false,
		"searching": false,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table = $('#nasabahTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table1 = $('#prospekTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table2 = $('#clientTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table3 = $('#partnerTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table4 = $('#apiTable').DataTable({
		"columnDefs": [{
			"defaultContent": "-",
			"targets": "_all",
			"orderable": false, "targets": [0]
		}],
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": false
	});

	table.on('order.dt search.dt', function () {
		updateRowNumbers();
	}).draw();

	table1.on('order.dt search.dt', function () {
		updateRowNumbers1();
	}).draw();

	table2.on('order.dt search.dt', function () {
		updateRowNumbers2();
	}).draw();

	table3.on('order.dt search.dt', function () {
		updateRowNumbers3();
	}).draw();

	table4.on('order.dt search.dt', function () {
		updateRowNumbers3();
	}).draw();

	// $("#apiTable").footable();
	// $("#histTable").footable();
	// $("#apvTable").footable();
	// $("#pdgTable").footable();
	// $("#rjcTable").footable();
	// $("#prospekTable").footable();
	// $("#nasabahTable").footable();
	// $("#clientTable").footable();
	// $("#partnerTable").footable();
	// $("#bingotable").footable();
	// $("#bingo2table").footable();
});

function updateRowNumbers() {
	table.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers1() {
	table1.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers2() {
	table2.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers3() {
	table3.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function updateRowNumbers4() {
	table4.rows({ search: 'applied' }).every(function (rowIdx) {
		this.cell(rowIdx, 0).data(rowIdx + 1);
	});
}

function checkUnitCode() {
	$.ajax({
		url: base_url + "home/check_unit",
		type: "GET",
		dataType: "html",
		success: function (result) {
			var json = $.parseJSON(result);
			if (json.unit_code == "" && (json.Position == "Advisor" || json.Position == "Partner")) {
				alert("Harap mengisi kode unit terlebih dahulu sebelum mengisi data Bingo !");
				window.location = base_url + "home/profile";
			}
		},
		error: function (result) {
			alert("Gagal check unit code !");
			console.log(result);
		}
	});
}

// function confirmation(d, b) {
// 	var base = base_url + "Productivity/Delete?d=" + d;
// 	//alert(base)
// 	var r = confirm("Apa anda yakin ingin menghapus data ini ?");
// 	if (r == true) {
// 		// window.location.assign(base);
// 		// questionID = $(this).attr("data-id");
// 		$.ajax({
// 			url: base_url + "Productivity/Delete",
// 			dataType: "html",
// 			type: "GET",
// 			data: "d=" + d,
// 			success: function (result) {
// 				console.log(result);
// 				alert("Data telah berhasil dihapus!");
// 				// window.location.reload();
// 				$.ajax({
// 					url: base_url + "Productivity/get_userweb",
// 					dataType: "html",
// 					type: "POST",
// 					data: "d=" + d + "&b=" + b,
// 					success: function (result2) {
// 						var json = $.parseJSON(result2);
// 						console.log(json);
// 						console.log(json.length);
// 						//   alert("Data telah berhasil dihapus!");
// 						var html = "";
// 						if (json.length > 0) {
// 							for (var i = 0; i < json.length; i++) {
// 								html += "<tr data-id='" + i + "'>" +
// 									"<td>" + (i + 1) + "</td>" +
// 									"<td>" + json[i].employee_name + "</td>" +
// 									"<td>" + json[i].employee_name + "</td>" +
// 									"<td>" + json[i].employee_name + "</td>" +
// 									"<td>" + json[i].employee_name + "</td>" +
// 									"<td>" + json[i].employee_name + "</td>" +
// 									"</tr>";
// 							}
// 						} else {
// 							html = "<tr><td colspan='6' align='center'><span class='fa fa-exclamation-circle'></span> &nbsp;Tidak ada jawaban ditemukan!</td></tr>";
// 						}
// 						$("#tbod_ans").html(html);

// 					},
// 					error: function (json) {
// 						console.log(json);
// 					}
// 				});
// 			},
// 			error: function (result) {
// 				console.log(result);
// 			}
// 		});
// 	}
// }


$(document).ready(function (e) {
	checkUnitCode();
	$('#api,#new_api,#old_api,#premi_bulanan').on('input', function() {
        // Remove non-numeric characters
        var value = $(this).val().replace(/\D/g, '');
        
        // Add thousand separators
        $(this).val(value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'));
    });

    $('#premi_bulanan').on('input', function() {
        $("#radio_1bln").trigger("change");
    });

	$("body").on("click", ".btnDelete1", function (e) {
		var rowIdx = $(this).attr("data-index");
		var id = $(this).attr("data-id");
		var so = $(this).attr("data-so");
		var base = base_url + "Productivity/Delete?d=" + id;
		//alert(base)
		var r = confirm("Apa anda yakin ingin menghapus data ini ??");
		if (r == true) {
			$.ajax({
				url: base,
				type: "GET",
				dataType: "html",
				success: function (result) {
					showFlashMessage("Data removed successfully !", "success");
					var pageInfo = table1.page.info().page;
					var row = $("tr[data-index='" + rowIdx + "']");
					table1.row(row).remove().draw('page');
					table1.search(table.search()).draw(true);
					table1.page(pageInfo).draw("page");
				},
				error: function (result) {
					alert("Gagal delete !");
					console.log(result);
				}
			})
		}
	});

	$("body").on("click", ".btnDelete", function (e) {
		var rowIdx = $(this).attr("data-index");
		var id = $(this).attr("data-id");
		var so = $(this).attr("data-so");
		var base = base_url + "Productivity/Delete?d=" + id;
		//alert(base)
		var r = confirm("Apa anda yakin ingin menghapus data ini ??");
		if (r == true) {
			$.ajax({
				url: base,
				type: "GET",
				dataType: "html",
				success: function (result) {
					alert("Data berhasil dihapus !");
					var pageInfo = table.page.info().page;
					var row = $("tr[data-index='" + rowIdx + "']");
					table.row(row).remove().draw('page');
					table.search(table.search()).draw(true);
					table.page(pageInfo).draw("page");
				},
				error: function (result) {
					alert("Gagal delete !");
					console.log(result);
				}
			})
		}
	});

	$("body").on("click", ".btnDelete2", function (e) {
		var rowIdx = $(this).attr("data-index");
		var id = $(this).attr("data-id");
		var so = $(this).attr("data-so");
		var base = base_url + "Productivity/Delete?d=" + id;
		//alert(base)
		var r = confirm("Apa anda yakin ingin menghapus data ini ??");
		if (r == true) {
			$.ajax({
				url: base,
				type: "GET",
				dataType: "html",
				success: function (result) {
					alert("Data berhasil dihapus !");
					var pageInfo = table2.page.info().page;
					var row = $("tr[data-index='" + rowIdx + "']");
					table2.row(row).remove().draw('page');
					table2.search(table2.search()).draw(true);
					table2.page(pageInfo).draw("page");
				},
				error: function (result) {
					alert("Gagal delete !");
					console.log(result);
				}
			})
		}
	});

	$("body").on("click", ".btnDelete3", function (e) {
		var rowIdx = $(this).attr("data-index");
		var id = $(this).attr("data-id");
		var so = $(this).attr("data-so");
		var base = base_url + "Productivity/Delete?d=" + id;
		//alert(base)
		var r = confirm("Apa anda yakin ingin menghapus data ini ??");
		if (r == true) {
			$.ajax({
				url: base,
				type: "GET",
				dataType: "html",
				success: function (result) {
					alert("Data berhasil dihapus !");
					var pageInfo = table3.page.info().page;
					var row = $("tr[data-index='" + rowIdx + "']");
					table3.row(row).remove().draw('page');
					table3.search(table3.search()).draw(true);
					table3.page(pageInfo).draw("page");
				},
				error: function (result) {
					alert("Gagal delete !");
					console.log(result);
				}
			})
		}
	});

	$("body").on("click", ".btTukar", function (e) {
		var id = $(this).attr("data-id");
		var img = $(this).attr("data-img");
		// var title = $(this).attr("data-title");
		var nama = $(this).attr("data-nama");
		var email = $(this).attr("data-email");
		var phone = $(this).attr("data-phone");
		var addr = $(this).attr("data-address");
		var note = $(this).attr("data-notes");
		var estimates = $(this).attr("data-estimates");
		var budget = $(this).attr("data-budget");
		var position = $(this).attr("data-position");
		var nik = $(this).attr("data-nik");
		var premi = $(this).attr("data-premi");
		var produk = $(this).attr("data-produk");
		var termin = $(this).attr("data-termin");
		var api = $(this).attr("data-api");
		var nopolis = $(this).attr("data-nopolis");
		var spkj = $(this).attr("data-spkj");
		var jobs = $(this).attr("data-jobs");
		var region = $(this).attr("data-region");
		var datefrom = $(this).attr("data-datefrom");
		var dateto = $(this).attr("data-dateto");
		var ilustrasi = $(this).attr("data-ilustrasi");
		var ktp = $(this).attr("data-ktp");
		var bukti = $(this).attr("data-bukti");
		tempID = id;
		tempNm = "";
		$("#imgHadiah").attr("src", base_url + "uploads/profile/" + img);
		$("#titleSpan").html(position);
		$("#descSpan").html(nama);
		$("#descSpan2").html(email);
		$("#descSpan3").html(phone);
		$("#descSpan4").html(addr);
		$("#descSpan5").html(note);
		if (position == "Prospect") {
			$("#descSpan6").html('Rp ' + formatThousand(estimates));
			$("#descSpan7").html('Rp ' + formatThousand(budget));
			$("#descSpan17").html(formatDate2(datefrom) + " - " + formatDate2(dateto));
		} else {
			$("#descSpan6").html('');
			$("#descSpan7").html('');
			$("#descSpan17").html('');
		}

		if (position === 'Nasabah') {
			$("#descSpan8").html(nik);
			$("#descSpan9").html(nopolis);
			$("#descSpan10").html(spkj);
			$("#descSpan18").html(formatThousand(premi));
			$("#descSpan19").html(produk);
			$("#descSpan20").html((termin != "") ? termin + " bulan" : "-");
			$("#descSpan11").html(formatThousand(api));
			$("#descSpan15").html(jobs);
			$("#descSpan16").html(region);
			if (ilustrasi != "")
				$("#descSpan12").html("<a href='" + base_url + "uploads/attachment/" + ilustrasi + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
			else 
				$("#descSpan12").html("-");
			if (ktp != "")
				$("#descSpan13").html("<a href='" + base_url + "uploads/attachment/" + ktp + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
			else 
				$("#descSpan13").html("-");
			if (bukti != "")
				$("#descSpan14").html("<a href='" + base_url + "uploads/attachment/" + bukti + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
			else 
				$("#descSpan14").html("-");
		} else {
			$("#descSpan8").html("");
			$("#descSpan9").html("");
			$("#descSpan10").html("");
			$("#descSpan11").html("");
			$("#descSpan12").html("-");
			$("#descSpan13").html("-");
			$("#descSpan14").html("-");
			$("#descSpan15").html("");
			$("#descSpan16").html("");
		}
		
		// Check the value of position
		if (position === 'Prospect') {
			// Show the elements
			$("#budgetid").show();
			$("#estimatesid").show();
			$("#regionid").show();
			$("#jobsid").show();
			$("#timeid").show();
		} else {
			// Hide the elements
			$("#budgetid").hide();
			$("#estimatesid").hide();
			$("#regionid").hide();
			$("#jobsid").hide();
			$("#timeid").hide();
		}

		if (position === 'Nasabah') {
			// Show the elements individually
			$("#nikid").show();
			if (nopolis === '') {
				$("#spajid").show();
			} else if (spkj === '') {
				$("#nopolisid").show();
			}
			$("#nopolisid").show();

			$("#apiid").show();
			$("#ilustrasiid").show();
			$("#ktpid").show();
			$("#buktiBayarid").show();
		} else {
			// Hide the elements individually
			$("#nikid").hide();
			$("#nopolisid").hide();
			$("#spajid").hide();
			$("#apiid").hide();
			$("#ilustrasiid").hide();
			$("#ktpid").hide();
			$("#buktiBayarid").hide();
		}


		$("#tukarDialog").modal("show");
	});

	$("body").on("click", ".btApi", function (e) {
		var id = $(this).attr("data-id");
		var img = $(this).attr("data-img");
		// var title = $(this).attr("data-title");
		var nama = $(this).attr("data-nama");
		var email = $(this).attr("data-email");
		var phone = $(this).attr("data-phone");
		var addr = $(this).attr("data-address");
		var note = $(this).attr("data-notes");
		var estimates = $(this).attr("data-estimates");
		var budget = $(this).attr("data-budget");
		var position = $(this).attr("data-position");
		var nik = $(this).attr("data-nik");
		var api = $(this).attr("data-api");
		var nopolis = $(this).attr("data-nopolis");
		var spkj = $(this).attr("data-spkj");
		var jobs = $(this).attr("data-jobs");
		var region = $(this).attr("data-region");
		var datefrom = $(this).attr("data-datefrom");
		var dateto = $(this).attr("data-dateto");
		var ilustrasi = $(this).attr("data-ilustrasi");
		var ktp = $(this).attr("data-ktp");
		var bukti = $(this).attr("data-bukti");
		tempID = id;
		tempNm = "";
		$("#imgPhoto").attr("src", base_url + "uploads/profile/" + img);
		$("#nitleSpan").html(position);
		$("#nescSpan").html(nama);
		$("#nescSpan2").html(email);
		$("#nescSpan3").html(phone);
		$("#nescSpan4").html(addr);
		$("#nescSpan5").html(note);
		// if (position == "Prospect") {
		// 	$("#nescSpan6").html('Rp ' + formatThousand(estimates));
		// 	$("#nescSpan7").html('Rp ' + formatThousand(budget));
		// 	$("#nescSpan17").html(formatDate2(datefrom) + " - " + formatDate2(dateto));
		// } else {
		// 	$("#nescSpan6").html('');
		// 	$("#nescSpan7").html('');
		// 	$("#nescSpan17").html('');
		// }

		if (position === 'Nasabah') {
			$("#nescSpan8").html(nik);
			$("#nescSpan9").html(nopolis);
			$("#nescSpan10").html(spkj);
			$("#nescSpan11").html(formatThousand(api));
			$("#nescSpan15").html(jobs);
			$("#nescSpan16").html(region);
			if (ilustrasi != "")
				$("#nescSpan12").html("<a href='" + base_url + "uploads/attachment/" + ilustrasi + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
			else 
				$("#nescSpan12").html("-");
			if (ktp != "")
				$("#nescSpan13").html("<a href='" + base_url + "uploads/attachment/" + ktp + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
			else 
				$("#nescSpan13").html("-");
			if (bukti != "")
				$("#nescSpan14").html("<a href='" + base_url + "uploads/attachment/" + bukti + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
			else 
				$("#nescSpan14").html("-");
		} else {
			$("#nescSpan8").html("");
			$("#nescSpan9").html("");
			$("#nescSpan10").html("");
			$("#nescSpan11").html("");
			$("#nescSpan12").html("-");
			$("#nescSpan13").html("-");
			$("#nescSpan14").html("-");
			$("#nescSpan15").html("");
			$("#nescSpan16").html("");
		}

		if (position === 'Nasabah') {
			// Show the elements individually
			if (nopolis === '') {
				$("#spajid2").show();
				$("#nopolisid2").hide();
			} else if (spkj === '') {
				$("#nopolisid2").show();
				$("#spajid2").hide();
			}
		} 

		$("#new_api").val("");
		$("#new_ilustrasi").val("");
		$("#new_ktp").val("");
		$("#new_bukti").val("");

		$("#apiDialog").modal("show");
	});


	$("body").on("click","#btCommitUpdate", function(e) {
		var new_api = $("#new_api").val();
		if (new_api == "") {
			$("#error_newapi").html("New API harus diisi terlebih dahulu !");
			$("#error_newapi").show();
		} else {
			$("#error_newapi").html("");
			$("#error_newapi").hide();
			var formData = new FormData();

		    // Append the file
		    var fileInput = document.getElementById('new_ilustrasi');
		    if (fileInput.files.length > 0) {
		        formData.append('ilustrasi', fileInput.files[0]);
		    }
		    var fileInput2 = document.getElementById('new_ktp');
		    if (fileInput2.files.length > 0) {
		        formData.append('ktp', fileInput2.files[0]);
		    }
		    var fileInput3 = document.getElementById('new_bukti');
		    if (fileInput3.files.length > 0) {
		        formData.append('bukti', fileInput3.files[0]);
		    }

		    // Append extra parameters
		    formData.append('api', $('#new_api').val());
		    formData.append('id', tempID);

		    $.ajax({
		        url: base_url + 'Productivity/updateapi', // Replace with your server upload URL
		        type: 'POST',
		        data: formData,
		        contentType: false, // Important: Prevent jQuery from setting the Content-Type header
		        processData: false, // Important: Prevent jQuery from processing the data
		        success: function(response) {
		        	console.log(response);
		        	var json = $.parseJSON(response);
		        	showFlashMessage("Success, file uploaded successfully", "success");

		        	$("#nescSpan11").html(formatThousand(json.new_api));
		        	$(".polis[data-id='" + tempID + "']").html(formatThousand(json.new_api));
		        	if (json.ilustrasi != "") {
		        		$('.btApi[data-id="' + tempID + '"]').attr("data-ilustrasi",json.ilustrasi);
		        		$('.btTukar[data-id="' + tempID + '"]').attr("data-ilustrasi",json.ilustrasi);
		        	}
		        	if (json.ktp != "") {
		        		$(".btApi[data-id='" + tempID + "']").attr("data-ktp",json.ktp);
		        		$(".btTukar[data-id='" + tempID + "']").attr("data-ktp",json.ktp);
		        	}
		        	if (json.bukti != "") {
		        		$(".btApi[data-id='" + tempID + "']").attr("data-bukti",json.bukti);
		        		$(".btTukar[data-id='" + tempID + "']").attr("data-bukti",json.bukti);
		        	}
		        	$(".btApi[data-id='" + tempID + "']").attr("data-api",json.new_api);
		        	$(".btTukar[data-id='" + tempID + "']").attr("data-api",json.new_api);
		        	
		        	
		        	if (json.ilustrasi != "")
						$("#nescSpan12").html("<a href='" + base_url + "uploads/attachment/" + json.ilustrasi + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
					else 
						$("#nescSpan12").html("-");
					if (json.ktp != "")
						$("#nescSpan13").html("<a href='" + base_url + "uploads/attachment/" + json.ktp + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
					else 
						$("#nescSpan13").html("-");
					if (json.bukti != "")
						$("#nescSpan14").html("<a href='" + base_url + "uploads/attachment/" + json.bukti + "' target='_blank'><span class='fa fa-download'></span> &nbsp;Download</a>")
					else 
						$("#nescSpan14").html("-");
		        	$("#apiDialog").modal("hide");
		        },
		        error: function(xhr, status, error) {
		            alert('Update API failed !');
		            console.error(xhr.responseText);
		        }
		    });
		}
	});

	$("body").on("click", ".btNotes", function (e) {
		var notes = $(this).attr("data-notes");
		var id = $(this).attr("data-id");
		$("#reasonBox").val(notes);
		$("#hidid").val(id);
		$("#reasonDialog").modal("show");
	});

	$("body").on("click", ".btKomisi", function (e) {
		var nama = $(this).attr("data-nama");
		var email = $(this).attr("data-email");
		var phone = $(this).attr("data-phone");
		var gender = $(this).attr("data-gender");
		var id = $(this).attr("data-id");
		var status = $(this).attr("data-status");
		var position = $(this).attr("data-position");
		var hiddenindex = $(this).attr("data-index");

		if (gender === 'M') {
			gender2 = 'Male';
		} else {
			gender2 = 'Female';
		}

		$("#namastatus").html("<strong>" + nama + "</strong>");
		$("#namastatus1").html("<strong>" + email + "</strong>");
		$("#namastatus2").html("<strong>" + gender2 + "</strong>");
		$("#namastatus3").html("<strong>" + phone + "</strong>");
		$("#hiddenid").val(id);
		$("#statusid").val(status);
		$("#posid").val(position);
		$("#hiddenindex").val(hiddenindex);
		$("#statusDialog").modal("show");
	});

	$("body").on("change", "#radio_spaj,#radio_polis", function(e) {
		var checked = $("#radio_spaj").prop("checked");

		if (checked) {
			$("#divSpaj").show();
			$("#divPolis").hide();
		} else {
			$("#divSpaj").hide();
			$("#divPolis").show();
		}
	});

	$("body").on("change", "#radio_konvensional,#radio_tradisional,#radio_1bln,#radio_3bln,#radio_6bln,#radio_1thn", function(e) {
		var checked_konv = $("#radio_konvensional").prop("checked");
		var checked_trad = $("#radio_tradisional").prop("checked");

		var checked_1bln = $("#radio_1bln").prop("checked");
		var checked_3bln = $("#radio_3bln").prop("checked");
		var checked_6bln = $("#radio_6bln").prop("checked");
		var checked_1thn = $("#radio_1thn").prop("checked");

		var multiplier = 0;
		if (checked_konv) {
			if (checked_1bln)
				multiplier = 12;
			else if (checked_3bln)
				multiplier = 12/5.7;
			else if (checked_6bln)
				multiplier = 12/2.9;
			else
				multiplier = 12/11;
		} else {
			if (checked_1bln)
				multiplier = 12;
			else if (checked_3bln)
				multiplier = 4;
			else if (checked_6bln)
				multiplier = 2;
			else
				multiplier = 12/11.0;
			// if (checked_1bln)
			// 	multiplier = 1;
			// else if (checked_3bln)
			// 	multiplier = 2.9;
			// else if (checked_6bln)
			// 	multiplier = 5.7;
			// else
			// 	multiplier = 11;
		}

		if ($("#premi_bulanan").val() != "") {
			var total_api = Math.round(parseFloat($("#premi_bulanan").val().replaceAll(".","")) * multiplier);
			$("#api").val(total_api);
		} else {
			$("#api").val("");
		}
		$("#api").trigger("input");
	});

	$("#radio_polis").trigger("change");
	$("#radio_spaj").trigger("change");

	$("body").on("click", "#btsave_stats", function (e) {
		var rowIdx =$('#hiddenindex').val();
		var rowd= rowIdx-1;
		var status = $('#statusid').val();
		var id = $('#hiddenid').val();
		var pos = $('#posid').val();
		var base = base_url + "Productivity/updatestatus?status=" + status + "&id=" + id + "&position=" + pos;

		$.ajax({
			url: base,
			type: "GET",
			dataType: "html",
			success: function (result) {
				showFlashMessage("Status saved successfully !", "success");
				$("#statusDialog").modal("hide");
				// var pageInfo = table1.page.info().page;
				// var row = $("tr[data-index='" + rowIdx + "']");
				$(".btKomisi[data-id='" + id + "']").attr("data-status", status);
				if(pos==='Prospect'){
					var pageInfo = table1.page.info().page;
				var row = table1.row(rowd).node(); // Select the row

				// Change the fifth column (index 4) text to 'B' for the second row
				$(row).find("td:eq(5)").text(status);
				console.log("Updated value:", $(row).find("td:eq(5)").text());
				}else if(pos==='Client'){
					var pageInfo = table2.page.info().page;
					var row = table2.row(rowd).node(); // Select the row
	
					// Change the fifth column (index 4) text to 'B' for the second row
					$(row).find("td:eq(5)").text(status);
					console.log("Updated value:", $(row).find("td:eq(5)").text());
				}else if(pos==='Nasabah'){
					var pageInfo = table.page.info().page;
					var row = table.row(rowd).node(); // Select the row
	
					// Change the fifth column (index 4) text to 'B' for the second row
					$(row).find("td:eq(5)").text(status);
					console.log("Updated value:", $(row).find("td:eq(5)").text());
				}
				


			},
			error: function (result) {
				alert("Gagal delete !");
				console.log(result);
			}
		})
	});

	$("body").on("click", "#btadd_notes", function (e) {
		var id = $('#hidid').val();
		var notes = $("#reasonBox").val();
		var base = base_url + "Productivity/insertnotes";

		$.ajax({
			url: base,
			type: "POST",
			dataType: "html",
			data: "id=" + id + "&notes=" + notes,
			success: function (result) {
				showFlashMessage( "Notes saved successfully !", "success");
				$("#reasonDialog").modal("hide");
			},
			error: function (result) {
				alert("Gagal delete !");
				console.log(result);
			}
		})
	});

	$("body").on("click", "#btnext", function(e) {
		// Validate answer
		var flag = true;
		if (curridx == 0) {
			var name = $("#txtname").val();
			var email = $("#txtemail").val();
			var address = $("#txtaddress").val();
			var phone = $("#txtphone").val();

			if (name == "") {
				$("#error_name").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_name").show();
				flag = false;
			} else {
				$("#error_name").hide();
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
			if (budget.length <= 0) {
				$("#error_budget").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_budget").show();
				flag = false;
			} else {
				$("#error_budget").hide();
			}

		} 

		if (flag) {
			// $("#" + allTabs[curridx]).addClass("pass");
			curridx++;
			$("#" + allTabs[curridx]).tab("show");


			if (curridx == allTabs.length - 1) {
				$("#btsubmit").show();
				$("#btnext").hide();
			}
		}
	});

	$("body").on("click", "#btsubmit", function(e) {
		// Validate answer
		var flag = true;
		if (curridx == 5) {
			var investasi = $(".investasi:checked");
			var rencana = $(".rencana:checked");
			if (investasi.length <= 0) {
				$("#error_investasi").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_investasi").show();
				flag = false;
			} else {
				$("#error_investasi").hide();
			}
			if (rencana.length <= 0) {
				$("#error_rencana").html("<span class='fa fa-exclamation-circle'></span> &nbsp;Invalid, this question has not been answered !");
				$("#error_rencana").show();
				flag = false;
			} else {
				$("#error_rencana").hide();
			}
		} 

		if (flag) {
			var name = $("#txtname").val();
			var email = $("#txtemail").val();
			var address = $("#txtaddress").val();
			var phone = $("#txtphone").val();

			var goals = $(".goals:checked");
			var saving = $(".saving:checked");
			var dana = $(".dana:checked");
			var pensiun = $(".pensiun:checked");
			var spending = $(".spending:checked");
			var amount = $(".amount:checked");
			var budget = $(".budget:checked");
			var proteksi = $(".proteksi:checked");
			var investasi = $(".investasi:checked");
			var rencana = $(".rencana:checked");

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

			var conf = confirm("Are you sure want to submit this questionaire ?");
			if (conf) {
				$.ajax({
					url: base_url + "Productivity/answer_research",
					type: "POST",
					dataType: "html",
					data: "name=" + encodeURIComponent(name) + "&email=" + encodeURIComponent(email) + "&address=" + encodeURIComponent(address) + "&phone=" + encodeURIComponent(phone) + "&goals=" + encodeURIComponent(goalList.join(",")) + "&saving=" + encodeURIComponent(savingList.join(",")) + "&dana=" + encodeURIComponent(danaList.join(",")) + "&pensiun=" + encodeURIComponent(pensiunList.join(",")) + "&spending=" + encodeURIComponent(spendingList.join(",")) + 
						  "&amount=" + encodeURIComponent(amountList.join(",")) + "&budget=" + encodeURIComponent(budgetList.join(",")) + "&proteksi=" + encodeURIComponent(proteksiList.join(",")) + "&investasi=" + encodeURIComponent(investasiList.join(",")) + "&rencana=" + encodeURIComponent(rencanaList.join(",")),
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

	$("body").on("click",".goals", function(e) {
		var goals = $(".goals:checked");
		if (goals.length > 3) {
			e.preventDefault();
			alert("You can only choose maximum 3 answers !");
		}
	});

	$("body").on("click",".saving,.dana,.pensiun,.spending,.amount,.budget,.proteksi,.investasi,.rencana", function(e) {
		var classNm = $(this).prop('class');
		var objs = $("." + classNm + ":checked");
		if (objs.length > 1) {
			e.preventDefault();
			alert("You can only choose 1 answers !");
		}
	});
});