// Javascript
var tempID = 0;
var tempNm = "";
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

	$("#histTable").footable();
	$("#apvTable").footable();
	$("#pdgTable").footable();
	$("#rjcTable").footable();
});

$(document).ready(function(e) {
	$("body").on("click", ".btViewReason", function(e) {
		var reason = $(this).attr("data-reason");
		$("#reasonBox").val(reason);
		$("#reasonDialog").modal("show");
	});

	$("body").on("click", ".btTukar", function(e) {
		var id = $(this).attr("data-id");
		var img = $(this).attr("data-img");
		var title = $(this).attr("data-title");
		var desc = $(this).attr("data-desc");
		tempID = id;
		tempNm = "";
		$("#imgHadiah").attr("src", base_url + "uploads/hadiah/" + img);
		$("#titleSpan").html(title);
		$("#descSpan").html(desc);
		$("#tukarDialog").modal("show");
	});


	$("body").on("click", "#btCommitTukar", function(e) {
		var jml = $("#numQty").val();
		$.ajax({
			url: base_url + "Prize/tukarpoin",
			type: "POST",
			dataType: "html",
			data: "hadiahID=" + tempID + "&jml=" + jml,
			success: function(result) {
				console.log(result);
				if (result != "") {
					showFlashMessage("Error, " + result, "danger");
				} else {
					showFlashMessage("Sukses, request penukaran poin sudah dikirimkan, menunggu approval admin !", "success");
					$("#tukarDialog").modal("hide");
					window.setTimeout(function() { window.location.reload() }, 3000);
				}
			},
			error: function(result) {
				console.log(result);
				showFlashMessage("Error, gagal mengirimkan request penukaran poin !", "danger");
			}
		})
	})
});